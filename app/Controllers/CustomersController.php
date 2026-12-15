<?php

namespace App\Controllers;

use App\Domain\Models\CustomersModel;
use App\Helpers\FlashMessage;
use DI\Container;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class CustomersController extends BaseController
{
    public function __construct(
        Container $container,
        private CustomersModel $customersModel
    ) {
        parent::__construct($container);
    }

    public function index(Request $request, Response $response, array $args): Response
    {
        $customers = $this->customersModel->getAll();

        $data = [
            'title' => 'Customers',
            'customers' => $customers
        ];

        return $this->render($response, 'admin/customers/customers.IndexView.php', $data);
    }

    public function add(Request $request, Response $response, array $args): Response
    {
        $data = [
            'title' => 'Add Customer'
        ];

        return $this->render($response, 'admin/customers/customers.AddView.php', $data);
    }

    public function insert(Request $request, Response $response, array $args): Response
    {
        $data = $request->getParsedBody();

        $first_name = trim($data['first_name'] ?? '');
        $last_name = trim($data['last_name'] ?? '');
        $email = trim($data['email'] ?? '');
        $user_id = trim($data['user_id'] ?? '');
        $address = trim($data['address'] ?? '');
        $phone = trim($data['phone'] ?? '');
        $date_of_birth = trim($data['date_of_birth'] ?? '');

        if ($first_name === '' || $last_name === '' || $email === '') {
            FlashMessage::error('Please fill in all required fields!');
            return $this->redirect($request, $response, 'admin.customers.add');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            FlashMessage::error('Please enter a valid email address!');
            return $this->redirect($request, $response, 'admin.customers.add');
        }

        if ($user_id !== '' && !ctype_digit($user_id)) {
            FlashMessage::error('User ID must be a number!');
            return $this->redirect($request, $response, 'admin.customers.add');
        }

        if ($user_id !== '' && !$this->customersModel->userExists($user_id)) {
            FlashMessage::error('This User ID does not exist!');
            return $this->redirect($request, $response, 'admin.customers.add');
        }

        if ($user_id !== '' && $this->customersModel->userIdExists($user_id, 0)) {
            FlashMessage::error('This User ID is already assigned to another customer!');
            return $this->redirect($request, $response, 'admin.customers.add');
        }

        if ($date_of_birth !== '' && !$this->isValidDate($date_of_birth)) {
            FlashMessage::error('Please enter a valid date of birth!');
            return $this->redirect($request, $response, 'admin.customers.add');
        }

        if ($user_id === '') {
            $user_id = null;
        }

        if ($address === '') {
            $address = null;
        }

        if ($phone === '') {
            $phone = null;
        }

        if ($date_of_birth === '') {
            $date_of_birth = null;
        }

        $customerData = [
            'user_id' => $user_id,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'address' => $address,
            'phone' => $phone,
            'date_of_birth' => $date_of_birth
        ];

        $this->customersModel->insert($customerData);

        FlashMessage::success('Customer successfully added!');

        return $this->redirect($request, $response, 'admin.customers.index');
    }

    public function edit(Request $request, Response $response, array $args): Response
    {
        $id = $args['id'];

        $customer = $this->customersModel->findById($id);

        if ($customer === false) {
            FlashMessage::error('Customer not found!');
            return $this->redirect($request, $response, 'admin.customers.index');
        }

        $data = [
            'title' => "Customer {$id}",
            'customer' => $customer
        ];

        return $this->render($response, 'admin/customers/customers.EditView.php', $data);
    }

    public function update(Request $request, Response $response, array $args): Response
    {
        $id = $args['id'];

        $data = $request->getParsedBody();

        $first_name = trim($data['first_name'] ?? '');
        $last_name = trim($data['last_name'] ?? '');
        $email = trim($data['email'] ?? '');
        $user_id = trim($data['user_id'] ?? '');
        $address = trim($data['address'] ?? '');
        $phone = trim($data['phone'] ?? '');
        $date_of_birth = trim($data['date_of_birth'] ?? '');

        if ($first_name === '' || $last_name === '' || $email === '') {
            FlashMessage::error('Please fill in all required fields!');
            return $this->redirect($request, $response, 'admin.customers.edit', ['id' => $id]);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            FlashMessage::error('Please enter a valid email address!');
            return $this->redirect($request, $response, 'admin.customers.edit', ['id' => $id]);
        }

        if ($user_id !== '' && !ctype_digit($user_id)) {
            FlashMessage::error('User ID must be a number!');
            return $this->redirect($request, $response, 'admin.customers.edit', ['id' => $id]);
        }

        if ($user_id !== '' && !$this->customersModel->userExists($user_id)) {
            FlashMessage::error('This User ID does not exist!');
            return $this->redirect($request, $response, 'admin.customers.edit', ['id' => $id]);
        }

        if ($user_id !== '' && $this->customersModel->userIdExists($user_id, $id)) {
            FlashMessage::error('This User ID is already assigned to another customer!');
            return $this->redirect($request, $response, 'admin.customers.edit', ['id' => $id]);
        }

        if ($date_of_birth !== '' && !$this->isValidDate($date_of_birth)) {
            FlashMessage::error('Please enter a valid date of birth!');
            return $this->redirect($request, $response, 'admin.customers.edit', ['id' => $id]);
        }

        if ($user_id === '') {
            $user_id = null;
        }

        if ($address === '') {
            $address = null;
        }

        if ($phone === '') {
            $phone = null;
        }

        if ($date_of_birth === '') {
            $date_of_birth = null;
        }

        $customerData = [
            'user_id' => $user_id,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'address' => $address,
            'phone' => $phone,
            'date_of_birth' => $date_of_birth
        ];

        $count = $this->customersModel->update($id, $customerData);

        FlashMessage::success("{$count} Customer(s) successfully updated!");

        return $this->redirect($request, $response, 'admin.customers.index');
    }

    public function delete(Request $request, Response $response, array $args): Response
    {
        $id = $args['id'];

        $this->customersModel->delete($id);

        FlashMessage::success("Successfully deleted customer {$id}!");

        return $this->redirect($request, $response, 'admin.customers.index');
    }

    private function isValidDate(string $date): bool
    {
        $dateObject = \DateTime::createFromFormat('Y-m-d', $date);

        if ($dateObject === false || $dateObject->format('Y-m-d') !== $date) {
            return false;
        } else {
            return true;
        }
    }
}
