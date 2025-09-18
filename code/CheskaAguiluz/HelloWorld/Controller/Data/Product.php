<?php
namespace CheskaAguiluz\HelloWorld\Controller\Data;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\Result\JsonFactory;
use CheskaAguiluz\HelloWorld\Model\Data\Product as ProductModel;

class Product extends Action
{
    protected $jsonFactory;
    protected $productModel;

    public function __construct(
        Context $context,
        JsonFactory $jsonFactory,
        ProductModel $productModel
    ) {
        parent::__construct($context);
        $this->jsonFactory = $jsonFactory;
        $this->productModel = $productModel;
    }

    public function execute()
    {
        $resultJson = $this->jsonFactory->create();
        $products = $this->productModel->getProductsJson();

        return $resultJson->setData(json_decode($products, true));
    }
}