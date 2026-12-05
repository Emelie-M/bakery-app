<?php

namespace App\Controllers;

use App\Domain\Models\CategoryModel;
use DI\Container;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Helpers\FlashMessage;
use App\Helpers\FileUploadHelper;
use Psr\Http\Message\UploadedFileInterface;

class CategoryController extends BaseController
{
    public function __construct(
        Container $container,
        private CategoryModel $categoryModel
    ) {
        parent::__construct($container);
    }

    /**
     * Display the list of all products.
     */
    public function index(Request $request, Response $response, array $args): Response
    {
        // TODO: 1. Fetch all products using $this->productsModel->getAll()
        $category = $this->categoryModel->getAll();
        // TODO: 2. Create a $data array with 'title' and 'products' keys
        $data = [
            'title' => 'Admin Dashboard',
            'categories' => $category
        ];
        // TODO: 3. Render the view 'admin/products/products.IndexView.php' and pass $data
        return $this->render($response, 'admin/categories/categories.IndexView.php', $data);
    }

    public function create(Request $request, Response $response, array $args): Response
    {
        // TODO: 1. Fetch all categories using $this->productsModel->getAllCategories()
        // TODO: 2. Create a $data array with 'title', and 'categories' keys
        $data = [
            'title' => 'Admin Dashboard'
        ];
        // TODO: 3. Render the view 'admin/products/products.CreateView.php' and pass $data
        return $this->render($response, 'admin/categories/categories.CreateView.php', $data);
    }

    public function store(Request $request, Response $response, array $args): Response
    {


        // TODO: 1. Get form data using $request->getParsedBody()
        $data = $request->getParsedBody();
        // TODO: 2. Validate required fields (name and price)
        //       - If validation fails, set an error flash message using the FlashMessage helper class
        //         and redirect back to 'products.create'
        $name = trim($data['name'] ?? '');

        if ($name === '') {
            FlashMessage::error('Product name is invalid!');

            return $this->redirect($request, $response, 'admin.categories.create');
        }
        // TODO: 3. Save to database using $this->productsModel->createAndGetId()


        $dbdata = [
            'name' => $name,
            'description' => $data['description']
        ];
        $id = $this->categoryModel->createAndGetId($dbdata);
        // TODO: 4. Set a success flash message using the FlashMessage helper class
        FlashMessage::success('Category successfully created!');
        // TODO: 5. Redirect to the product list ('products.index')
        return $this->redirect($request, $response, 'admin.categories.index');
    }

    public function edit(Request $request, Response $response, array $args): Response
    {
        // TODO: 1. Get the product ID from the route arguments
        $id = $args['id'];
        // TODO: 2. Fetch the product
        $category = $this->categoryModel->findById($id);
        // TODO: 3. If product not found, set an error flash message using the FlashMessage helper class
        //          and redirect to 'products.index'
        if ($category === false) {
            FlashMessage::error('Category not found!');
            return $this->redirect($request, $response, 'admin.categories.index');
        }
        // TODO: 4. Fetch all categories
        // TODO: 5. Create a $data array with 'title', 'product', and 'categories' keys
        $data = [
            'title' => "Category {$id}",
            'category' => $category
        ];
        // TODO: 6. Render the view 'admin/products/products.EditView.php' and pass $data
        return $this->render($response, 'admin/categories/categories.EditView.php', $data);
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
        $name = trim($data['name'] ?? '');

        if ($name === '') {
            FlashMessage::error('Category name is invalid!');

            return $this->redirect($request, $response, 'admin.categories.edit');
        }
        // TODO: 4. Update the product
        $count = $this->categoryModel->update($id, $data);
        // TODO: 5. Set a success flash message using the FlashMessage helper class
        FlashMessage::success("{$count} Categories(s) successfully updated!");
        // TODO: 6. Redirect to the product list ('products.index')
        return $this->redirect($request, $response, 'admin.categories.index');
    }

    public function delete(Request $request, Response $response, array $args): Response
    {
        // TODO: 1. Get the product ID from the route arguments
        $id = $args['id'];
        // TODO: 2. Delete the product
        $this->categoryModel->delete($id);
        // TODO: 3. Set a success flash message using the FlashMessage helper class
        FlashMessage::success("Successfully deleted category {$id}!");
        // TODO: 4. Redirect to the product list ('products.index')
        return $this->redirect($request, $response, 'admin.categories.index');
    }

    /**
     * Upload a new image for a product (POST /admin/products/{id}/image).
     */
}
