<?php

namespace App\Controllers;

use App\Domain\Models\ProductsModel;
use DI\Container;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Helpers\FlashMessage;
use App\Helpers\FileUploadHelper;
use Psr\Http\Message\UploadedFileInterface;
use App\Helpers\Core\JsonRenderer;

class ProductsController extends BaseController
{
    public function __construct(
        Container $container,
        private ProductsModel $productsModel,
        private JsonRenderer $jsonRenderer
    ) {
        parent::__construct($container);
    }

    /**
     * Display the list of all products.
     */
    public function index(Request $request, Response $response, array $args): Response
    {
        // TODO: 1. Fetch all products using $this->productsModel->getAll()
        $products = $this->productsModel->getAll();
        // TODO: 2. Create a $data array with 'title' and 'products' keys
        $data = [
            'title' => 'Admin Dashboard',
            'products' => $products
        ];
        // TODO: 3. Render the view 'admin/products/products.IndexView.php' and pass $data
        return $this->render($response, 'admin/products/products.IndexView.php', $data);
    }

    public function create(Request $request, Response $response, array $args): Response
    {
        // TODO: 1. Fetch all categories using $this->productsModel->getAllCategories()
        $categories = $this->productsModel->getAllCategories();
        // TODO: 2. Create a $data array with 'title', and 'categories' keys
        $data = [
            'title' => 'Admin Dashboard',
            'categories' => $categories
        ];
        // TODO: 3. Render the view 'admin/products/products.CreateView.php' and pass $data
        return $this->render($response, 'admin/products/products.CreateView.php', $data);
    }

    public function store(Request $request, Response $response, array $args): Response
    {


        // TODO: 1. Get form data using $request->getParsedBody()
        $data = $request->getParsedBody();
        // TODO: 2. Validate required fields (name and price)
        //       - If validation fails, set an error flash message using the FlashMessage helper class
        //         and redirect back to 'products.create'
        $name = trim($data['name'] ?? '');
        $price = $data['price'] ?? '';
        $stock_quantity = $data['stock_quantity'] ?? '';

        if ($name === '' || $price === '' || $stock_quantity === '' || !is_numeric($stock_quantity) || $stock_quantity < 0 || !is_numeric($price) || $price < 0) {
            FlashMessage::error('Product name, price or stock is invalid!');

            return $this->redirect($request, $response, 'admin.products.create');
        }
        // TODO: 3. Save to database using $this->productsModel->createAndGetId()


        $dbdata = [
            'category_id' => $data['category_id'],
            'name' => $name,
            'price' => $price,
            'description' => $data['description'],
            'stock_quantity' => $stock_quantity,
            'featured' => $data['featured']
        ];
        $id = $this->productsModel->createAndGetId($dbdata);
        // TODO: 4. Set a success flash message using the FlashMessage helper class
        FlashMessage::success(trans('flash.product_created'));
        // TODO: 5. Redirect to the product list ('products.index')
        return $this->redirect($request, $response, 'admin.products.index');
    }

    public function edit(Request $request, Response $response, array $args): Response
    {
        // TODO: 1. Get the product ID from the route arguments
        $id = $args['id'];
        // TODO: 2. Fetch the product
        $product = $this->productsModel->findById($id);
        // TODO: 3. If product not found, set an error flash message using the FlashMessage helper class
        //          and redirect to 'products.index'
        if ($product === false) {
            FlashMessage::error('Product not found!');
            return $this->redirect($request, $response, 'admin.products.index');
        }
        // TODO: 4. Fetch all categories
        $categories = $this->productsModel->getAllCategories();
        // TODO: 5. Create a $data array with 'title', 'product', and 'categories' keys
        $data = [
            'title' => "Product {$id}",
            'product' => $product,
            'categories' => $categories,
            'image' => $this->productsModel->getPrimaryImage($id)
        ];
        // TODO: 6. Render the view 'admin/products/products.EditView.php' and pass $data
        return $this->render($response, 'admin/products/products.EditView.php', $data);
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
        $price = $data['price'] ?? '';

        if ($name === '' || $price === '' || !is_numeric($price) || $price < 0) {
            FlashMessage::error('Product name or price is invalid!');

            return $this->redirect($request, $response, 'admin.products.edit');
        }
        // TODO: 4. Update the product
        $count = $this->productsModel->update($id, $data);
        // TODO: 5. Set a success flash message using the FlashMessage helper class
        FlashMessage::success(trans('flash.product_updated'));
        // TODO: 6. Redirect to the product list ('products.index')
        return $this->redirect($request, $response, 'admin.products.index');
    }

    public function delete(Request $request, Response $response, array $args): Response
    {
        // TODO: 1. Get the product ID from the route arguments
        $id = $args['id'];
        // TODO: 2. Delete the product
        $this->productsModel->delete($id);
        // TODO: 3. Set a success flash message using the FlashMessage helper class
        FlashMessage::success(trans('flash.product_deleted'));
        // TODO: 4. Redirect to the product list ('products.index')
        return $this->redirect($request, $response, 'admin.products.index');
    }

    /**
     * Upload a new image for a product (POST /admin/products/{id}/image).
     */
    public function uploadImage(Request $request, Response $response, array $args): Response
    {
        // TODO: 1. Get the product ID from the route arguments.
        //          If the product does not exist, set an error flash message using the
        //          FlashMessage helper class and redirect to 'products.index'.
        $productId = $args['id'];
        if (!$this->productsModel->findById($productId)) {
            FlashMessage::error('Product ID invalid!');
            return $this->redirect($request, $response, 'admin.products.index');
        }

        // TODO: 2. Get the uploaded file named 'image' from the request.
        //          If there is none, set an error flash message using the FlashMessage
        //          helper class and redirect back to 'products.edit'.
        $uploadedFiles = $request->getUploadedFiles();
        $uploadedFile = $uploadedFiles['image'] ?? null;

        if (!$uploadedFile instanceof UploadedFileInterface) {
            FlashMessage::error('No image was received. Please choose an image.');
            return $this->redirect($request, $response, 'admin.products.edit', ['id' => $productId]);
        }

        // TODO: 3. Upload the file using the FileUploadHelper class, with the same
        //          configuration as in Step 5 except:
        //          - 'directory' => APP_BASE_DIR_PATH . '/public/uploads/products'
        //          - 'filenamePrefix' => 'product_'
        $config = [
            'directory' => APP_BASE_DIR_PATH . '/public/uploads/products/',
            'allowedTypes' => [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/gif' => 'gif'
            ],
            'maxSize' => 2 * 1024 * 1024,
            'filenamePrefix' => 'product_'
        ];

        $result = FileUploadHelper::upload($uploadedFile, $config);

        // TODO: 4. If the upload succeeded:
        //          - save 'uploads/products/' followed by the new filename as the
        //            product's primary image
        //          - set a success flash message using the FlashMessage helper class
        //       Otherwise, set an error flash message with the result's message.
        if ($result->isSuccess()) {
            $filename = $result->getData();

            // Store the path relative to the public directory.
            $filePath = 'uploads/products/' . $filename;
            $this->productsModel->setPrimaryImage($productId, $filePath);

            FlashMessage::success('Product image uploaded successfully!');
        } else {
            FlashMessage::error($result->getMessage());
        }

        // TODO: 5. Redirect back to 'products.edit' for this product.
        return $this->redirect($request, $response, 'admin.products.edit', ['id' => $productId]);
    }

    /**
     * Search products (GET /api/products/search?q=...&category=...).
     */
    public function search(Request $request, Response $response, array $args): Response
    {
        // TODO: 1. Read the 'q' and 'category' query parameters.
        //          - q: trimmed, or an empty string if missing
        //          - category: an int if present, otherwise null
        $queryParams = $request->getQueryParams();

        $searchTerm = '';

        if (isset($queryParams['q'])) {
            $searchTerm = trim($queryParams['q']);
        }

        $categoryId = null;

        if (isset($queryParams['category'])) {
            $categoryId = (int) $queryParams['category'];
        }
        // TODO: 2. If the search term is longer than 100 characters, keep only the
        //          first 100 (see the hint).
        if (mb_strlen($searchTerm) > 100) {
            $searchTerm = mb_substr($searchTerm, 0, 100);
        }
        // TODO: 3. Search the products with the model method from Step 1.
        $products = $this->productsModel->searchProducts($searchTerm, $categoryId);
        // TODO: 4. Return a JSON response with the keys:
        //          'success' => true, 'count', 'query', 'category_id', and 'products'.
        $data = [
            'success' => true,
            'count' => count($products),
            'query' => $searchTerm,
            'category_id' => $categoryId,
            'products' => $products
        ];
        return $this->jsonRenderer->json($response, $data);
    }

    /**
     * Display the public product list (GET /products).
     */
    public function userIndex(Request $request, Response $response, array $args): Response
    {
        // TODO: 1. Get all products with their category name and primary image.
        //          searchProducts() from Step 1, called without a search term or
        //          category, returns exactly that.
        $products = $this->productsModel->searchProducts();
        // TODO: 2. Get all categories for the filter dropdown (getAllCategories()
        //          from Lab 5 already does this).
        $categories = $this->productsModel->getAllCategories();
        // TODO: 3. Render 'products/userProductIndexView.php' with the keys
        //          'title' => 'Products', 'products', and 'categories'.
        $data = [
            'title' => 'Products',
            'products' => $products,
            'categories' => $categories
        ];

        return $this->render($response, 'products/userProductIndexView.php', $data);
    }

    /**
     * Display one product (GET /products/{id}).
     */
    public function userShow(Request $request, Response $response, array $args): Response
    {
        // TODO: 1. Fetch the product whose ID is in the route arguments (findById() from Lab 6).
        //          If it does not exist, set an error flash message using the FlashMessage
        //          helper class and redirect to 'products.public'.
        $id = $args['id'];
        $product = $this->productsModel->findById($id);

        if ($product === false) {
            FlashMessage::error('Product not found!');
            return $this->redirect($request, $response, 'products.public');
        }
        // TODO: 2. Get its primary image path (getPrimaryImage() from Lab 7).
        $image = $this->productsModel->getPrimaryImage($id);
        // TODO: 3. Render 'products/userProductShowView.php' with the keys
        //          'title' (the product's name), 'product', and 'image'.
        $data = [
            'title' => $product['name'],
            'product' => $product,
            'image' => $image
        ];

        return $this->render($response, 'products/userProductShowView.php', $data);
    }
}
