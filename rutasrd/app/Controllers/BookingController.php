<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\BookingModel;
use App\Models\ChatModel;
use App\Models\TripModel;
use App\Models\WalletModel;
use App\Services\CarpoolService;

final class BookingController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $userId = (int) $this->userId();

        $passengerBookings = (new BookingModel())->listByPassenger($userId);
        $driverBookings = (new BookingModel())->listByDriver($userId);
        $driverTrips = (new TripModel())->listByDriver($userId);

        $this->render('bookings.index', [
            'pageTitle' => 'Mis Viajes y Reservas — ' . APP_NAME,
            'passengerBookings' => $passengerBookings,
            'driverBookings' => $driverBookings,
            'driverTrips' => $driverTrips,
            'activeNav' => 'bookings',
            'extraCss' => ['pages/rutas.css'],
            'extraJs' => ['modules/pin-verify.js'],
        ]);
    }

    public function book(string $id): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            Session::flash('error', 'Token inválido.');
            $this->redirect('/viaje/' . (int) $id);
        }

        $seats = (int) ($_POST['seats_booked'] ?? 1);
        $method = (string) ($_POST['payment_method'] ?? 'online_card');
        $result = (new CarpoolService())->bookTrip((int) $id, (int) $this->userId(), $seats, $method);

        Session::flash($result['ok'] ? 'success' : 'error', $result['message']);
        $this->redirect($result['ok'] ? '/mis-viajes' : '/viaje/' . (int) $id);
    }

    public function respond(string $id): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            Session::flash('error', 'Token inválido.');
            $this->redirect('/mis-viajes');
        }

        $decision = (string) ($_POST['decision'] ?? 'reject');
        $result = (new CarpoolService())->respondBooking((int) $id, (int) $this->userId(), $decision);
        Session::flash($result['ok'] ? 'success' : 'error', $result['message']);
        $this->redirect('/mis-viajes');
    }

    public function verifyPin(string $id): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            Session::flash('error', 'Token inválido.');
            $this->redirect('/mis-viajes');
        }

        $pin = (string) ($_POST['boarding_pin'] ?? '');
        $result = (new CarpoolService())->verifyPin((int) $id, (int) $this->userId(), $pin);
        Session::flash($result['ok'] ? 'success' : 'error', $result['message']);
        $this->redirect('/mis-viajes');
    }

    public function cancel(string $id): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            Session::flash('error', 'Token inválido.');
            $this->redirect('/mis-viajes');
        }

        $result = (new CarpoolService())->cancelBooking((int) $id, (int) $this->userId());
        Session::flash($result['ok'] ? 'success' : 'error', $result['message']);
        $this->redirect('/mis-viajes');
    }

    public function review(string $id): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            Session::flash('error', 'Token inválido.');
            $this->redirect('/mis-viajes');
        }

        $rating = (int) ($_POST['rating'] ?? 5);
        $comment = (string) ($_POST['comment'] ?? '');
        $result = (new CarpoolService())->submitReview((int) $id, (int) $this->userId(), $rating, $comment);
        Session::flash($result['ok'] ? 'success' : 'error', $result['message']);
        $this->redirect('/mis-viajes');
    }

    public function chat(string $bookingId): void
    {
        $this->requireAuth();
        $userId = (int) $this->userId();
        $booking = (new BookingModel())->find((int) $bookingId);
        if (!$booking) {
            Session::flash('error', 'Reserva no encontrada.');
            $this->redirect('/mis-viajes');
        }

        $isParticipant = (int) $booking['passenger_id'] === $userId || (int) $booking['driver_id'] === $userId;
        if (!$isParticipant) {
            Session::flash('error', 'No tienes permiso para ver este chat.');
            $this->redirect('/mis-viajes');
        }
        if (!in_array($booking['status'], ['confirmed', 'boarded', 'completed'], true)) {
            Session::flash('error', 'El chat privado se desbloquea cuando la reserva está confirmada.');
            $this->redirect('/mis-viajes');
        }

        $messages = (new ChatModel())->listMessages((int) $bookingId);
        $this->render('bookings.chat', [
            'pageTitle' => 'Chat del Viaje #' . (int) $bookingId . ' — ' . APP_NAME,
            'booking' => $booking,
            'messages' => $messages,
            'activeNav' => 'bookings',
            'extraCss' => ['pages/rutas.css'],
        ]);
    }

    public function sendChat(string $bookingId): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            Session::flash('error', 'Token inválido.');
            $this->redirect('/viajes/chat/' . (int) $bookingId);
        }

        $userId = (int) $this->userId();
        $booking = (new BookingModel())->find((int) $bookingId);
        if (!$booking || ((int) $booking['passenger_id'] !== $userId && (int) $booking['driver_id'] !== $userId)) {
            Session::flash('error', 'No autorizado.');
            $this->redirect('/mis-viajes');
        }
        if (!in_array($booking['status'], ['confirmed', 'boarded', 'completed'], true)) {
            Session::flash('error', 'Chat bloqueado hasta confirmar la reserva.');
            $this->redirect('/mis-viajes');
        }

        $msg = trim((string) ($_POST['message'] ?? ''));
        if ($msg !== '') {
            (new ChatModel())->addMessage((int) $bookingId, $userId, $msg);
        }
        $this->redirect('/viajes/chat/' . (int) $bookingId);
    }

    public function wallet(): void
    {
        $this->requireAuth();
        $userId = (int) $this->userId();
        $walletModel = new WalletModel();
        $wallet = $walletModel->getOrCreate($userId);
        $transactions = $walletModel->listTransactions($userId);

        $this->render('wallet.index', [
            'pageTitle' => 'Mi Monedero — ' . APP_NAME,
            'wallet' => $wallet,
            'transactions' => $transactions,
            'activeNav' => 'wallet',
            'extraCss' => ['pages/rutas.css'],
        ]);
    }

    public function topupWallet(): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            Session::flash('error', 'Token inválido.');
            $this->redirect('/monedero');
        }

        $amount = (float) ($_POST['amount_rd'] ?? 0);
        if ($amount < 50 || $amount > 25000) {
            Session::flash('error', 'El monto de recarga prepagada debe estar entre RD$ 50 y RD$ 25,000.');
            $this->redirect('/monedero');
        }

        (new WalletModel())->topupPrepaid((int) $this->userId(), $amount);
        Session::flash('success', 'Recarga prepagada de RD$ ' . number_format($amount, 2) . ' aplicada a tu saldo de comisiones.');
        $this->redirect('/monedero');
    }
}
