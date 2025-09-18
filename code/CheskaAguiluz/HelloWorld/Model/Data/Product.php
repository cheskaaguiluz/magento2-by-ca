<?php
namespace CheskaAguiluz\HelloWorld\Model\Data;

use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Framework\Serialize\Serializer\Json;

class Product
{
    protected $productCollectionFactory;
    protected $jsonSerializer;

    public function __construct(
        CollectionFactory $productCollectionFactory,
        Json $jsonSerializer
    ) {
        $this->productCollectionFactory = $productCollectionFactory;
        $this->jsonSerializer = $jsonSerializer;
    }

    public function getProductsJson()
    {
        $collection = $this->productCollectionFactory->create();
        $collection->addAttributeToSelect(['name', 'price', 'sku']); // Select attributes

        $products = [];
        foreach ($collection as $product) {
            $products[] = [
                'name'  => $product->getName(),
                'sku'   => $product->getSku(),
                'price' => $product->getPrice(),
            ];
        }

        return $this->jsonSerializer->serialize($products);
    }
}