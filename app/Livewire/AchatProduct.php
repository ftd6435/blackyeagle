<?php

namespace App\Livewire;

use App\Models\CategoryModel;
use App\Models\ClientCategory;
use App\Models\ClientModel;
use App\Models\ProductModel;
use App\Models\Vente\BookingModel;
use App\Models\Vente\PaymentModel;
use App\Models\Vente\RefundModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class AchatProduct extends Component
{
    use WithPagination;

    public $activeTab = 'bookings'; // bookings or payments
    public $search = '';
    public $perPage = 10;

    // Booking Properties
    public $showBookingModal = false;
    public $editBookingMode = false;
    public $bookingId;
    public $client_id = '';
    public $bookingClientSearch = '';
    public $product_id = '';
    public $booking_date;
    public $quantity = 1;
    public $price = '';
    public $total_amount = '';
    public $booking_status = 'pending';
    public $bookingHasPayments = false;

    // Payment Properties
    public $showPaymentModal = false;
    public $editPaymentMode = false;
    public $paymentId;
    public $client_id_for_payment = '';
    public $paymentClientSearch = '';
    public $booking_id_for_payment = '';
    public $amount_paid = '';
    public $payment_date;
    public $payment_method = 'cash';
    public $is_old_payment = false;
    public $paid_where = '';
    public $notes = '';

    // Refund Properties
    public $showRefundModal = false;
    public $refund_booking_id = '';
    public $refund_amount = '';
    public $refund_date;
    public $refund_method = 'cash';
    public $refund_reason = '';

    protected $listeners = [
        'confirmDeleteBooking',
        'confirmCancelBooking',
    ];

    public function mount()
    {
        $this->booking_date = now()->format('Y-m-d');
        $this->payment_date = now()->format('Y-m-d');
        $this->refund_date = now()->format('Y-m-d');
    }

    private function requirePermission(string $permissionKey): void
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        abort_unless($user && $user->hasPermission($permissionKey), 403, 'Unauthorized.');
    }

    // ============================================
    // TAB SWITCHING
    // ============================================
    public function switchTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    // ============================================
    // BOOKING MANAGEMENT
    // ============================================

    protected function bookingRules()
    {
        $rules = [
            'client_id' => 'required|exists:client_models,id',
            'product_id' => 'required|exists:product_models,id',
            'booking_date' => 'required|date',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'booking_status' => 'required|in:pending,confirmed,cancelled',
        ];

        return $rules;
    }

    protected function bookingMessages()
    {
        return [
            'client_id.required' => 'Veuillez sélectionner un client.',
            'client_id.exists' => 'Le client sélectionné n\'existe pas.',
            'product_id.required' => 'Veuillez sélectionner un produit.',
            'product_id.exists' => 'Le produit sélectionné n\'existe pas.',
            'booking_date.required' => 'La date de réservation est obligatoire.',
            'booking_date.date' => 'La date de réservation doit être une date valide.',
            'quantity.required' => 'La quantité est obligatoire.',
            'quantity.integer' => 'La quantité doit être un nombre entier.',
            'quantity.min' => 'La quantité minimum est 1.',
            'price.required' => 'Le prix est obligatoire.',
            'price.numeric' => 'Le prix doit être un nombre.',
            'price.min' => 'Le prix ne peut pas être négatif.',
            'booking_status.required' => 'Le statut de la réservation est obligatoire.',
            'booking_status.in' => 'Le statut de la réservation sélectionné est invalide.',
        ];
    }

    public function updatedProductId()
    {
        if ($this->product_id) {
            $product = ProductModel::find($this->product_id);
            if ($product) {
                $this->price = $product->price;
                $this->calculateTotal();
            }
        }
    }

    public function updatedQuantity()
    {
        $this->calculateTotal();
    }

    public function updatedPrice()
    {
        $this->calculateTotal();
    }

    public function calculateTotal()
    {
        if ($this->quantity && $this->price) {
            $this->total_amount = $this->quantity * $this->price;
        }
    }

    public function openBookingModal()
    {
        $this->requirePermission('action.bookings.create');
        $this->resetBookingForm();
        $this->editBookingMode = false;
        $this->bookingHasPayments = false;
        $this->showBookingModal = true;
    }

    public function openEditBookingModal($id)
    {
        $this->requirePermission('action.bookings.update');
        $booking = BookingModel::with('payments')->findOrFail($id);

        // Prevent editing bookings with completed payment status
        if ($booking->payment_status === 'completed') {
            $this->dispatch('booking-error', message: 'Impossible de modifier une réservation avec un paiement complet.');
            return;
        }

        $this->bookingId = $booking->id;
        $this->client_id = $booking->client_id;
        $this->product_id = $booking->product_id;
        $this->booking_date = $booking->booking_date->format('Y-m-d');
        $this->quantity = $booking->quantity;
        $this->price = $booking->price;
        $this->total_amount = $booking->total_amount;
        $this->booking_status = $booking->status;
        $this->bookingHasPayments = $booking->payments->count() > 0;
        $this->bookingClientSearch = '';

        $this->editBookingMode = true;
        $this->showBookingModal = true;
    }

    public function saveBooking()
    {
        $this->requirePermission($this->editBookingMode ? 'action.bookings.update' : 'action.bookings.create');
        $this->validate($this->bookingRules(), $this->bookingMessages());

        try {
            DB::beginTransaction();

            if ($this->editBookingMode) {
                $booking = BookingModel::findOrFail($this->bookingId);

                // Prevent updating bookings with completed payment status
                if ($booking->payment_status === 'completed') {
                    $this->dispatch('booking-error', message: 'Impossible de modifier une réservation avec un paiement complet.');
                    DB::rollBack();
                    return;
                }

                // Check if booking has payments and prevent cancellation
                $totalPaid = (float) $booking->payments()->sum('amount_paid');
                $totalRefunded = (float) $booking->refunds()->sum('amount_refunded');
                $netPaid = max(0.0, $totalPaid - $totalRefunded);
                if ($netPaid > 0 && $this->booking_status === 'cancelled') {
                    $this->dispatch('booking-error', message: 'Impossible d\'annuler une réservation ayant déjà des paiements.');
                    DB::rollBack();
                    return;
                }
                $booking->update([
                    'client_id' => $this->client_id,
                    'product_id' => $this->product_id,
                    'booking_date' => $this->booking_date,
                    'quantity' => $this->quantity,
                    'price' => $this->price,
                    'total_amount' => $this->total_amount,
                    'status' => $this->booking_status,
                    'updated_by' => Auth::id(),
                ]);

                logActivity('Modification d\'une réservation', [
                    'booking_id' => $booking->id,
                    'client_id' => $this->client_id,
                    'product_id' => $this->product_id,
                    'quantity' => $this->quantity,
                    'total_amount' => $this->total_amount,
                    'status' => $this->booking_status,
                ], $booking);

                $message = 'Réservation mise à jour avec succès.';
            } else {
                // Create new booking
                $booking = BookingModel::create([
                    'client_id' => $this->client_id,
                    'product_id' => $this->product_id,
                    'booking_date' => $this->booking_date,
                    'quantity' => $this->quantity,
                    'price' => $this->price,
                    'total_amount' => $this->total_amount,
                    'payment_status' => 'pending',
                    'status' => $this->booking_status,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);

                logActivity('Création d\'une réservation', [
                    'booking_id' => $booking->id,
                    'client_id' => $this->client_id,
                    'product_id' => $this->product_id,
                    'quantity' => $this->quantity,
                    'total_amount' => $this->total_amount,
                    'status' => $this->booking_status,
                ], $booking);

                $message = 'Réservation créée avec succès.';
            }

            DB::commit();
            $this->closeBookingModal();
            $this->dispatch('booking-saved', message: $message);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('booking-error', message: 'Erreur: ' . $e->getMessage());
        }
    }

    public function cancelBooking($id)
    {
        $this->requirePermission('action.bookings.update');
        $booking = BookingModel::with('payments')->find($id);
        if (!$booking) {
            $this->dispatch('booking-error', message: 'Réservation non trouvée.');
            return;
        }

        // Check if booking status is pending
        if ($booking->status !== 'pending') {
            $this->dispatch('booking-error', message: 'Seules les réservations en attente peuvent être annulées.');
            return;
        }

        // Check if booking has any payments
        if ($booking->payments()->count() > 0) {
            $this->dispatch('booking-error', message: 'Impossible d\'annuler une réservation ayant des paiements.');
            return;
        }

        $this->dispatch('confirm-cancel-booking', [
            'id' => $id,
            'itemName' => 'la réservation #' . $booking->id
        ]);
    }

    public function confirmCancelBooking($data)
    {
        $this->requirePermission('action.bookings.update');
        try {
            $booking = BookingModel::findOrFail($data['id']);
            $booking->status = 'cancelled';
            $booking->save();

            logActivity('Annulation d\'une réservation', [
                'booking_id' => $booking->id,
                'client_id' => $booking->client_id,
                'product_id' => $booking->product_id,
            ], $booking);

            $this->dispatch('booking-cancelled', message: 'Réservation annulée avec succès.');
        } catch (\Exception $e) {
            $this->dispatch('booking-error', message: 'Erreur lors de l\'annulation.');
        }
    }

    public function deleteBooking($id)
    {
        // Check if user is super admin

        /**
         * @var User $currentUser
         */
        $currentUser = Auth::user();
        if (!$currentUser->hasPermission('action.bookings.delete')) {
            $this->dispatch('booking-error', message: 'Seul le Super Admin peut supprimer une réservation.');
            return;
        }

        $booking = BookingModel::with('payments')->find($id);
        if (!$booking) {
            $this->dispatch('booking-error', message: 'Réservation non trouvée.');
            return;
        }

        // Check if booking has any payments
        if ($booking->payments()->count() > 0) {
            $this->dispatch('booking-error', message: 'Impossible de supprimer une réservation ayant des paiements.');
            return;
        }

        // Check if booking status is cancelled
        if ($booking->status !== 'cancelled') {
            $this->dispatch('booking-error', message: 'Seules les réservations annulées peuvent être supprimées.');
            return;
        }

        $this->dispatch('confirm-delete-booking', [
            'id' => $id,
            'itemName' => 'la réservation #' . $booking->id
        ]);
    }

    public function confirmDeleteBooking($data)
    {
        $this->requirePermission('action.bookings.delete');
        try {
            $booking = BookingModel::findOrFail($data['id']);

            logActivity('Suppression d\'une réservation', [
                'booking_id' => $booking->id,
                'client_id' => $booking->client_id,
                'product_id' => $booking->product_id,
                'total_amount' => $booking->total_amount,
            ], $booking);

            $booking->delete();

            $this->dispatch('booking-deleted', message: 'Réservation supprimée avec succès.');
        } catch (\Exception $e) {
            $this->dispatch('booking-error', message: 'Erreur lors de la suppression.');
        }
    }

    public function closeBookingModal()
    {
        $this->showBookingModal = false;
        $this->resetBookingForm();
    }

    private function resetBookingForm()
    {
        $this->bookingId = null;
        $this->client_id = '';
        $this->bookingClientSearch = '';
        $this->product_id = '';
        $this->booking_date = now()->format('Y-m-d');
        $this->quantity = 1;
        $this->price = '';
        $this->total_amount = '';
        $this->booking_status = 'pending';
        $this->bookingHasPayments = false;
        $this->resetErrorBag();
    }

    // ============================================
    // PAYMENT MANAGEMENT
    // ============================================

    protected function paymentRules()
    {
        $rules = [
            'client_id_for_payment' => 'required|exists:client_models,id',
            'booking_id_for_payment' => 'required|exists:booking_models,id',
            'amount_paid' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,mobile_money,bank_transfer,other',
            'is_old_payment' => 'boolean',
            'paid_where' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf(fn() => (bool) $this->is_old_payment),
            ],
        ];

        return $rules;
    }

    protected function paymentMessages()
    {
        return [
            'client_id_for_payment.required' => 'Veuillez sélectionner un client.',
            'client_id_for_payment.exists' => 'Le client sélectionné n\'existe pas.',
            'booking_id_for_payment.required' => 'Veuillez sélectionner une réservation.',
            'booking_id_for_payment.exists' => 'La réservation sélectionnée n\'existe pas.',
            'amount_paid.required' => 'Le montant payé est obligatoire.',
            'amount_paid.numeric' => 'Le montant payé doit être un nombre.',
            'amount_paid.min' => 'Le montant payé ne peut pas être négatif.',
            'payment_date.required' => 'La date de paiement est obligatoire.',
            'payment_date.date' => 'La date de paiement doit être une date valide.',
            'payment_method.required' => 'La méthode de paiement est obligatoire.',
            'payment_method.in' => 'La méthode de paiement sélectionnée est invalide.',
            'paid_where.required' => 'Veuillez préciser où le paiement a été effectué.',
        ];
    }

    protected function refundRules()
    {
        return [
            'refund_booking_id' => 'required|exists:booking_models,id',
            'refund_amount' => 'required|numeric|min:0.01',
            'refund_date' => 'required|date',
            'refund_method' => 'required|in:cash,mobile_money,bank_transfer,other',
        ];
    }

    protected function refundMessages()
    {
        return [
            'refund_booking_id.required' => 'La rÃ©servation est obligatoire.',
            'refund_booking_id.exists' => 'La rÃ©servation sÃ©lectionnÃ©e est invalide.',
            'refund_amount.required' => 'Le montant Ã  rembourser est obligatoire.',
            'refund_amount.numeric' => 'Le montant Ã  rembourser doit Ãªtre un nombre.',
            'refund_amount.min' => 'Le montant Ã  rembourser doit Ãªtre supÃ©rieur Ã  0.',
            'refund_date.required' => 'La date de remboursement est obligatoire.',
            'refund_date.date' => 'La date de remboursement doit Ãªtre une date valide.',
            'refund_method.required' => 'La mÃ©thode de remboursement est obligatoire.',
            'refund_method.in' => 'La mÃ©thode de remboursement sÃ©lectionnÃ©e est invalide.',
        ];
    }

    public function updatedClientIdForPayment()
    {
        // Reset booking selection when client changes
        $this->booking_id_for_payment = '';
    }

    public function updatedIsOldPayment($value)
    {
        if (!(bool) $value) {
            $this->paid_where = '';
        }
    }

    public function openPaymentModal()
    {
        $this->requirePermission('action.payments.create');
        $this->resetPaymentForm();
        $this->editPaymentMode = false;
        $this->showPaymentModal = true;
    }

    public function openEditPaymentModal($id)
    {
        $this->requirePermission('action.payments.update');
        $payment = PaymentModel::findOrFail($id);

        $this->paymentId = $payment->id;
        $this->client_id_for_payment = $payment->client_id;
        $this->booking_id_for_payment = $payment->booking_id;
        $this->amount_paid = $payment->amount_paid;
        $this->payment_date = $payment->payment_date->format('Y-m-d');
        $this->payment_method = $payment->payment_method;
        $this->is_old_payment = (bool) $payment->is_old_payment;
        $this->paid_where = $payment->paid_where ?? '';
        $this->notes = $payment->notes;
        $this->paymentClientSearch = '';

        $this->editPaymentMode = true;
        $this->showPaymentModal = true;
    }

    public function savePayment()
    {
        $this->requirePermission($this->editPaymentMode ? 'action.payments.update' : 'action.payments.create');
        $this->validate($this->paymentRules(), $this->paymentMessages());

        try {
            DB::beginTransaction();

            $booking = BookingModel::with(['payments', 'refunds'])->findOrFail($this->booking_id_for_payment);

            // Calculate remaining amount
            $totalPaid = (float) $booking->payments()->sum('amount_paid');
            $totalRefunded = (float) $booking->refunds()->sum('amount_refunded');

            // If editing, exclude current payment from total
            if ($this->editPaymentMode) {
                $currentPayment = PaymentModel::find($this->paymentId);
                if ($currentPayment) {
                    $totalPaid -= (float) $currentPayment->amount_paid;
                }
            }

            $netPaid = max(0.0, $totalPaid - $totalRefunded);
            $remainingAmount = (float) $booking->total_amount - $netPaid;

            // Check if payment exceeds remaining amount
            if ($this->amount_paid > $remainingAmount) {
                $this->dispatch('payment-error', message: 'Le montant payé (' . number_format($this->amount_paid, 0, ',', ' ') . ' GNF) dépasse le montant restant (' . number_format($remainingAmount, 0, ',', ' ') . ' GNF).');
                DB::rollBack();
                return;
            }

            if ($this->editPaymentMode) {
                $payment = PaymentModel::findOrFail($this->paymentId);
                $payment->update([
                    'booking_id' => $this->booking_id_for_payment,
                    'client_id' => $booking->client_id,
                    'amount_paid' => $this->amount_paid,
                    'payment_date' => $this->payment_date,
                    'payment_method' => $this->payment_method,
                    'is_old_payment' => (bool) $this->is_old_payment,
                    'paid_where' => (bool) $this->is_old_payment ? $this->paid_where : null,
                    'notes' => $this->notes,
                    'updated_by' => Auth::id(),
                ]);

                logActivity('Modification d\'un paiement', [
                    'payment_id' => $payment->id,
                    'booking_id' => $this->booking_id_for_payment,
                    'amount_paid' => $this->amount_paid,
                    'payment_method' => $this->payment_method,
                ], $payment);

                $message = 'Paiement mis à jour avec succès.';
            } else {
                // Create new payment
                $payment = PaymentModel::create([
                    'client_id' => $booking->client_id,
                    'booking_id' => $this->booking_id_for_payment,
                    'amount_paid' => $this->amount_paid,
                    'payment_date' => $this->payment_date,
                    'payment_method' => $this->payment_method,
                    'is_old_payment' => (bool) $this->is_old_payment,
                    'paid_where' => (bool) $this->is_old_payment ? $this->paid_where : null,
                    'notes' => $this->notes,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);

                logActivity('Création d\'un paiement', [
                    'payment_id' => $payment->id,
                    'booking_id' => $this->booking_id_for_payment,
                    'amount_paid' => $this->amount_paid,
                    'payment_method' => $this->payment_method,
                ], $payment);

                $message = 'Paiement enregistré avec succès.';
            }

            // Update booking payment status and handle client category assignment
            $this->updateBookingPaymentStatus($booking);
            $this->handleClientCategoryAssignment($booking);

            DB::commit();
            $this->closePaymentModal();
            $this->dispatch('payment-saved', message: $message);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('payment-error', message: 'Erreur: ' . $e->getMessage());
        }
    }

    private function updateBookingPaymentStatus($booking)
    {
        $totalPaid = (float) $booking->payments()->sum('amount_paid');
        $totalRefunded = (float) $booking->refunds()->sum('amount_refunded');
        $netPaid = max(0.0, $totalPaid - $totalRefunded);

        if ($netPaid >= (float) $booking->total_amount) {
            $booking->payment_status = 'completed';
        } elseif ($netPaid > 0) {
            $booking->payment_status = 'partial';
        } else {
            $booking->payment_status = 'pending';
        }

        // Auto-confirm booking status when payment is made
        if ($netPaid > 0 && $booking->status !== 'confirmed') {
            $booking->status = 'confirmed';
        }

        $booking->save();
    }

    private function handleClientCategoryAssignment($booking)
    {
        $client = $booking->client;
        $totalPaid = (float) $booking->payments()->sum('amount_paid');
        $totalRefunded = (float) $booking->refunds()->sum('amount_refunded');
        $netPaid = max(0.0, $totalPaid - $totalRefunded);

        // Get categories sorted by level
        $level1Category = CategoryModel::where('level', 1)->first();
        $level2Category = CategoryModel::where('level', 2)->first();
        $level3Category = CategoryModel::where('level', 3)->first();

        if (!$level1Category || !$level2Category || !$level3Category) {
            return; // Categories not properly set up
        }

        // Check if client is currently only assigned to level 1
        $activeCategories = $client->categories()->wherePivot('status', true)->get();
        $hasActiveLevel3 = $activeCategories->contains(fn($category) => (int) $category->level === 3);

        if ($hasActiveLevel3) {
            return;
        }

        $isOnlyLevel1 = $activeCategories->count() === 1 && $activeCategories->first()->level === 1;

        if ($isOnlyLevel1) {
            // Check if payment is complete
            $isPaymentComplete = $netPaid >= (float) $booking->total_amount;

            if ($isPaymentComplete) {
                // Full payment at once - assign level 2 and 3, only keep level 3 active
                // Deactivate level 1
                ClientCategory::where('client_id', $client->id)
                    ->where('category_id', $level1Category->id)
                    ->update(['status' => false, 'updated_by' => Auth::id()]);

                // Assign level 2 (inactive)
                ClientCategory::updateOrCreate(
                    ['client_id' => $client->id, 'category_id' => $level2Category->id],
                    ['status' => false, 'created_by' => Auth::id(), 'updated_by' => Auth::id()]
                );

                // Assign level 3 (active)
                ClientCategory::updateOrCreate(
                    ['client_id' => $client->id, 'category_id' => $level3Category->id],
                    ['status' => true, 'created_by' => Auth::id(), 'updated_by' => Auth::id()]
                );

                // Update client state to "finaliser"
                $client->state = 'finaliser';
                $client->save();

                logActivity('Assignation automatique de catégorie (Niveau 3)', [
                    'client_id' => $client->id,
                    'client_name' => $client->first_name . ' ' . $client->last_name,
                    'booking_id' => $booking->id,
                    'from_level' => 1,
                    'to_level' => 3,
                    'reason' => 'Paiement complet',
                    'client_state' => 'finaliser',
                ], $client);
            } else {
                // Partial payment - assign level 2 only
                // Deactivate level 1
                ClientCategory::where('client_id', $client->id)
                    ->where('category_id', $level1Category->id)
                    ->update(['status' => false, 'updated_by' => Auth::id()]);

                // Assign level 2 (active)
                ClientCategory::updateOrCreate(
                    ['client_id' => $client->id, 'category_id' => $level2Category->id],
                    ['status' => true, 'created_by' => Auth::id(), 'updated_by' => Auth::id()]
                );

                // Update client state to "sécuriser"
                $client->state = 'sécuriser';
                $client->save();

                logActivity('Assignation automatique de catégorie (Niveau 2)', [
                    'client_id' => $client->id,
                    'client_name' => $client->first_name . ' ' . $client->last_name,
                    'booking_id' => $booking->id,
                    'from_level' => 1,
                    'to_level' => 2,
                    'reason' => 'Paiement partiel',
                    'client_state' => 'sécuriser',
                ], $client);
            }
        } elseif ($activeCategories->count() === 1 && $activeCategories->first()->level === 2) {
            // Client is at level 2, check if payment is now complete
            $isPaymentComplete = $netPaid >= (float) $booking->total_amount;

            if ($isPaymentComplete) {
                // Deactivate level 2
                ClientCategory::where('client_id', $client->id)
                    ->where('category_id', $level2Category->id)
                    ->update(['status' => false, 'updated_by' => Auth::id()]);

                // Assign level 3 (active)
                ClientCategory::updateOrCreate(
                    ['client_id' => $client->id, 'category_id' => $level3Category->id],
                    ['status' => true, 'created_by' => Auth::id(), 'updated_by' => Auth::id()]
                );

                // Update client state to "finaliser"
                $client->state = 'finaliser';
                $client->save();

                logActivity('Assignation automatique de catégorie (Niveau 3)', [
                    'client_id' => $client->id,
                    'client_name' => $client->first_name . ' ' . $client->last_name,
                    'booking_id' => $booking->id,
                    'from_level' => 2,
                    'to_level' => 3,
                    'reason' => 'Complément de paiement',
                    'client_state' => 'finaliser',
                ], $client);
            }
        }
    }

    public function closePaymentModal()
    {
        $this->showPaymentModal = false;
        $this->resetPaymentForm();
    }

    private function resetPaymentForm()
    {
        $this->paymentId = null;
        $this->client_id_for_payment = '';
        $this->paymentClientSearch = '';
        $this->booking_id_for_payment = '';
        $this->amount_paid = '';
        $this->payment_date = now()->format('Y-m-d');
        $this->payment_method = 'cash';
        $this->is_old_payment = false;
        $this->paid_where = '';
        $this->notes = '';
        $this->resetErrorBag();
    }

    // ============================================
    // REFUND MANAGEMENT
    // ============================================

    public function openRefundModal($bookingId)
    {
        $this->requirePermission('action.refunds.create');

        $booking = BookingModel::with(['payments', 'refunds'])->findOrFail($bookingId);

        if ($booking->net_paid <= 0) {
            $this->dispatch('payment-error', message: 'Aucun montant à rembourser pour cette réservation.');
            return;
        }

        $this->refund_booking_id = (string) $booking->id;
        $this->refund_amount = '';
        $this->refund_date = now()->format('Y-m-d');
        $this->refund_method = 'cash';
        $this->refund_reason = '';
        $this->resetErrorBag();

        $this->showRefundModal = true;
    }

    public function closeRefundModal()
    {
        $this->showRefundModal = false;
        $this->refund_booking_id = '';
        $this->refund_amount = '';
        $this->refund_date = now()->format('Y-m-d');
        $this->refund_method = 'cash';
        $this->refund_reason = '';
        $this->resetErrorBag();
    }

    public function saveRefund()
    {
        $this->requirePermission('action.refunds.create');
        $this->validate($this->refundRules(), $this->refundMessages());

        try {
            DB::beginTransaction();

            $booking = BookingModel::with(['payments', 'refunds'])->findOrFail($this->refund_booking_id);
            $netPaid = (float) $booking->net_paid;

            if ((float) $this->refund_amount > $netPaid) {
                $this->dispatch('payment-error', message: 'Le montant à rembourser (' . number_format($this->refund_amount, 0, ',', ' ') . ' GNF) dépasse le montant payé net (' . number_format($netPaid, 0, ',', ' ') . ' GNF).');
                DB::rollBack();
                return;
            }

            $refund = RefundModel::create([
                'client_id' => $booking->client_id,
                'booking_id' => $booking->id,
                'payment_id' => null,
                'amount_refunded' => $this->refund_amount,
                'refund_date' => $this->refund_date,
                'refund_method' => $this->refund_method,
                'reason' => $this->refund_reason,
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            logActivity('Création d\'un remboursement', [
                'refund_id' => $refund->id,
                'booking_id' => $booking->id,
                'client_id' => $booking->client_id,
                'amount_refunded' => $this->refund_amount,
                'refund_method' => $this->refund_method,
            ], $refund);

            $this->updateBookingPaymentStatus($booking);

            DB::commit();
            $this->closeRefundModal();
            $this->dispatch('payment-saved', message: 'Remboursement enregistré avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('payment-error', message: 'Erreur: ' . $e->getMessage());
        }
    }

    // ============================================
    // RENDER
    // ============================================

    public function render()
    {
        $today = now()->toDateString();

        // Get today's bookings
        $bookings = BookingModel::with(['client', 'product', 'payments', 'refunds'])
            ->whereDate('booking_date', $today)
            ->when($this->search, function ($query) {
                $query->whereHas('client', function ($q) {
                    $q->where('first_name', 'like', '%' . $this->search . '%')
                        ->orWhere('last_name', 'like', '%' . $this->search . '%')
                        ->orWhere('code', 'like', '%' . $this->search . '%');
                })
                    ->orWhereHas('product', function ($q) {
                        $q->where('name', 'like', '%' . $this->search . '%');
                    });
            })
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage, pageName: 'bookingsPage');

        // Get today's payments
        $payments = PaymentModel::with(['client', 'booking.product'])
            ->whereDate('payment_date', $today)
            ->when($this->search, function ($query) {
                $query->whereHas('client', function ($q) {
                    $q->where('first_name', 'like', '%' . $this->search . '%')
                        ->orWhere('last_name', 'like', '%' . $this->search . '%')
                        ->orWhere('code', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage, pageName: 'paymentsPage');

        $bookingClientOptions = ClientModel::active()
            ->when($this->bookingClientSearch, function ($query) {
                $term = trim($this->bookingClientSearch);
                $query->where(function ($q) use ($term) {
                    $q->where('code', 'like', '%' . $term . '%')
                        ->orWhere('first_name', 'like', '%' . $term . '%')
                        ->orWhere('last_name', 'like', '%' . $term . '%')
                        ->orWhere('telephone', 'like', '%' . $term . '%')
                        ->orWhere('email', 'like', '%' . $term . '%');
                });
            })
            ->orderBy('first_name')
            ->limit(25)
            ->get();

        if ($this->client_id) {
            $selectedBookingClient = ClientModel::active()->whereKey($this->client_id)->first();
            if ($selectedBookingClient && !$bookingClientOptions->contains('id', $selectedBookingClient->id)) {
                $bookingClientOptions->prepend($selectedBookingClient);
            }
        }

        $paymentClientOptions = ClientModel::active()
            ->whereHas('bookings', function ($query) {
                $query->whereIn('payment_status', ['pending', 'partial']);
            })
            ->when($this->paymentClientSearch, function ($query) {
                $term = trim($this->paymentClientSearch);
                $query->where(function ($q) use ($term) {
                    $q->where('code', 'like', '%' . $term . '%')
                        ->orWhere('first_name', 'like', '%' . $term . '%')
                        ->orWhere('last_name', 'like', '%' . $term . '%')
                        ->orWhere('telephone', 'like', '%' . $term . '%')
                        ->orWhere('email', 'like', '%' . $term . '%');
                });
            })
            ->orderBy('first_name')
            ->limit(25)
            ->get();

        if ($this->client_id_for_payment) {
            $selectedPaymentClient = ClientModel::active()->whereKey($this->client_id_for_payment)->first();
            if ($selectedPaymentClient && !$paymentClientOptions->contains('id', $selectedPaymentClient->id)) {
                $paymentClientOptions->prepend($selectedPaymentClient);
            }
        }

        $products = ProductModel::active()->orderBy('level')->get();

        // Get pending bookings for payment dropdown (filtered by selected client)
        $pendingBookings = BookingModel::with(['client', 'product', 'payments', 'refunds'])
            ->whereIn('payment_status', ['pending', 'partial'])
            ->when($this->client_id_for_payment, function ($query) {
                $query->where('client_id', $this->client_id_for_payment);
            })
            ->orderBy('booking_date', 'desc')
            ->get();

        // Calculate statistics
        $stats = [
            'total_bookings_today' => BookingModel::whereDate('booking_date', $today)->count(),
            'total_payments_today' => PaymentModel::whereDate('payment_date', $today)->count(),
            'total_amount_today' => (float) PaymentModel::whereDate('payment_date', $today)->sum('amount_paid') - (float) RefundModel::whereDate('refund_date', $today)->sum('amount_refunded'),
            'pending_bookings' => BookingModel::where('payment_status', 'pending')->count(),
        ];

        \Illuminate\Support\Facades\View::share('title', "Gestion des Ventes");
        \Illuminate\Support\Facades\View::share('breadcrumb', "Vente > Produits");

        return view('livewire.achat-product', [
            'bookings' => $bookings,
            'payments' => $payments,
            'bookingClientOptions' => $bookingClientOptions,
            'paymentClientOptions' => $paymentClientOptions,
            'products' => $products,
            'pendingBookings' => $pendingBookings,
            'stats' => $stats,
        ]);
    }
}
