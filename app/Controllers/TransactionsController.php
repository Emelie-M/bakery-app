<?php

namespace App\Controllers;

use App\Domain\Models\TransactionsModel;
use App\Helpers\FlashMessage;
use DI\Container;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class TransactionsController extends BaseController
{
    public function __construct(
        Container $container,
        private TransactionsModel $transactionsModel
    ) {
        parent::__construct($container);
    }

    public function index(Request $request, Response $response, array $args): Response
    {
        $transactions = $this->transactionsModel->getAll();

        $data = [
            'title' => 'Transactions',
            'transactions' => $transactions
        ];

        return $this->render($response, 'admin/transactions/transactions.IndexView.php', $data);
    }

    public function edit(Request $request, Response $response, array $args): Response
    {
        $id = $args['id'];

        $transaction = $this->transactionsModel->findById($id);

        if ($transaction === false) {
            FlashMessage::error('Transaction not found!');
            return $this->redirect($request, $response, 'admin.transactions.index');
        }

        $products = $this->transactionsModel->getTransactionProducts($id);

        $data = [
            'title' => "Transaction {$id}",
            'transaction' => $transaction,
            'products' => $products
        ];

        return $this->render($response, 'admin/transactions/transactions.EditView.php', $data);
    }

    public function update(Request $request, Response $response, array $args): Response
    {
        $id = $args['id'];

        $data = $request->getParsedBody();
        $status = $data['status'] ?? '';

        $this->transactionsModel->updateStatus($id, $status);

        FlashMessage::success('Transaction status updated successfully!');

        return $this->redirect($request, $response, 'admin.transactions.index');
    }

    public function delete(Request $request, Response $response, array $args): Response
    {
        $id = $args['id'];

        $transaction = $this->transactionsModel->findById($id);

        if ($transaction === false) {
            FlashMessage::error('Transaction not found!');
            return $this->redirect($request, $response, 'admin.transactions.index');
        }

        $this->transactionsModel->delete($id);

        FlashMessage::success('Transaction deleted successfully!');

        return $this->redirect($request, $response, 'admin.transactions.index');
    }
}
