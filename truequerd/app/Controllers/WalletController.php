<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\WalletModel;

/**
 * Controlador de Wallet Comunitaria "Trukes" (Fase 3 - M5)
 */
class WalletController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $userId = (int)$this->userId();

        $wallet = WalletModel::getOrCreateWallet($userId);
        $ledger = WalletModel::getLedger((int)$wallet['id'], 40);

        $this->render('wallet.index', [
            'title'  => 'Wallet Comunitaria Coins - TruequeRD',
            'wallet' => $wallet,
            'ledger' => $ledger
        ]);
    }

    public function transfer(): void
    {
        $this->requireAuth();
        if (!$this->validateCsrf()) {
            return;
        }

        $userId = (int)$this->userId();
        $telefono = trim((string)$this->request->input('telefono', ''));
        $monto = (float)$this->request->input('monto', 0.0);
        $concepto = trim((string)$this->request->input('concepto', ''));

        if (empty($telefono) || $monto <= 0) {
            Session::setFlash('error', 'Ingresa un número de WhatsApp válido y un monto mayor a 0 Coins.');
            $this->redirect('wallet');
            return;
        }

        $res = WalletModel::transferP2P($userId, $telefono, $monto, $concepto);

        if ($res['success']) {
            Session::setFlash('success', "Transferencia exitosa: {$res['net']} Coins acreditados a {$res['dest_name']} (Comisión comunitaria 5%: {$res['fee']} Coins).");
        } else {
            Session::setFlash('error', $res['error'] ?? 'No se pudo completar la transferencia.');
        }

        $this->redirect('wallet');
    }
}
