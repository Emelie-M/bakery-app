<?php

namespace App\Controllers;

use App\Domain\Models\UserModel;
use DI\Container;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Helpers\FlashMessage;
use App\Helpers\FileUploadHelper;
use Psr\Http\Message\UploadedFileInterface;

class UserController extends BaseController
{
    public function __construct(
        Container $container,
        private UserModel $userModel
    ) {
        parent::__construct($container);
    }

    /**
     * Display the list of all products.
     */
    public function index(Request $request, Response $response, array $args): Response
    {
        // TODO: 1. Fetch all products using $this->productsModel->getAll()
        $users = $this->userModel->getAll();
        // TODO: 2. Create a $data array with 'title' and 'products' keys
        $data = [
            'title' => 'Admin Dashboard',
            'users' => $users
        ];
        // TODO: 3. Render the view 'admin/products/products.IndexView.php' and pass $data
        return $this->render($response, 'admin/users/users.IndexView.php', $data);
    }


    public function edit(Request $request, Response $response, array $args): Response
    {
        // TODO: 1. Get the product ID from the route arguments
        $id = $args['id'];
        // TODO: 2. Fetch the product
        $user = $this->userModel->findById($id);
        // TODO: 3. If product not found, set an error flash message using the FlashMessage helper class
        //          and redirect to 'products.index'
        if ($user === false) {
            FlashMessage::error('User not found!');
            return $this->redirect($request, $response, 'admin.users.index');
        }
        // TODO: 4. Fetch all categories
        // TODO: 5. Create a $data array with 'title', 'product', and 'categories' keys
        $data = [
            'title' => "User {$id}",
            'user' => $user
        ];
        // TODO: 6. Render the view 'admin/products/products.EditView.php' and pass $data
        return $this->render($response, 'admin/users/users.EditView.php', $data);
    }

    public function update(Request $request, Response $response, array $args): Response
    {
        // TODO: 1. Get the product ID from the route arguments
        $id = $args['id'];
        // TODO: 2. Get the submitted form data
        $data = $request->getParsedBody();
        // TODO: 3. Validate required fields (name and price)
        //       - If validation fails, set an error flash message using the FlashMessage helper class
        //         and redirect back to 'products.edit'
        $first_name = trim($data['first_name'] ?? '');
        $last_name = trim($data['last_name'] ?? '');
        $username = trim($data['username'] ?? '');
        $email = trim($data['email'] ?? '');
        $user = $this->userModel->findById($id);

        if ($first_name === '' || $last_name === '' || $username === '' || $email === '') {
            FlashMessage::error('First name or last name is invalid!');

            return $this->redirect($request, $response, 'admin.users.edit');
        }

        if ($user['username'] !== $username && $this->userModel->usernameExists($username)) {
            FlashMessage::error('Username already exists!');

            $uriArgs = [
                'id' => $id
            ];
            return $this->redirect($request, $response, 'admin.users.edit', $uriArgs);
        }

        if ($user['email'] !== $email && $this->userModel->emailExists($email)) {
            FlashMessage::error('Email already exists!');

            $uriArgs = [
                'id' => $id
            ];
            return $this->redirect($request, $response, 'admin.users.edit', $uriArgs);
        }
        // TODO: 4. Update the product
        $count = $this->userModel->update($id, $data);
        // TODO: 5. Set a success flash message using the FlashMessage helper class
        FlashMessage::success("{$count} User(s) successfully updated!");
        // TODO: 6. Redirect to the product list ('products.index')
        return $this->redirect($request, $response, 'admin.users.index');
    }

    public function delete(Request $request, Response $response, array $args): Response
    {
        // TODO: 1. Get the product ID from the route arguments
        $id = $args['id'];
        // TODO: 2. Delete the product
        $this->userModel->delete($id);
        // TODO: 3. Set a success flash message using the FlashMessage helper class
        FlashMessage::success("Successfully deleted user {$id}!");
        // TODO: 4. Redirect to the product list ('products.index')
        return $this->redirect($request, $response, 'admin.users.index');
    }

    public function resetPassword(Request $request, Response $response, array $args): Response
    {
        $id = $args['id'];
        $data = $request->getParsedBody();
        $password = trim($data['password'] ?? '');
        $this->userModel->resetPassword($id, $password);
        return $this->redirect($request, $response, 'admin.users.index');
    }


    public function editPassword(Request $request, Response $response, array $args): Response
    {
        // TODO: 1. Get the product ID from the route arguments
        $id = $args['id'];
        // TODO: 2. Fetch the product
        $user = $this->userModel->findById($id);
        // TODO: 3. If product not found, set an error flash message using the FlashMessage helper class
        //          and redirect to 'products.index'
        if ($user === null) {
            FlashMessage::error('User not found!');
            $uriArgs = [
                'id' => $id
            ];
            return $this->redirect($request, $response, 'admin.users.index', $uriArgs);
        }
        // TODO: 4. Fetch all categories
        // TODO: 5. Create a $data array with 'title', 'product', and 'categories' keys
        $data = [
            'title' => "User {$id}",
            'user' => $user
        ];
        // TODO: 6. Render the view 'admin/products/products.EditView.php' and pass $data
        return $this->render($response, 'admin/users/users.ResetView.php', $data);
    }
    /**
     * Upload a new image for a product (POST /admin/products/{id}/image).
     */
}
