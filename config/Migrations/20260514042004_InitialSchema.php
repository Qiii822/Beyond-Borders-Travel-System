<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class InitialSchema extends BaseMigration
{
    /**
     * Up Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/phinx/0/en/migrations.html#the-up-method
     *
     * @return void
     */
    public function up(): void
    {
        $this->table('articles')
            ->addColumn('title', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('slug', 'string', [
                'default' => null,
                'limit' => 191,
                'null' => true,
            ])
            ->addColumn('body', 'text', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('published', 'boolean', [
                'default' => false,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('slug')
                    ->setName('slug')
                    ->setType('unique')
            )
            ->create();

        $this->table('categories')
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => 64,
                'null' => false,
            ])
            ->create();

        $this->table('categories_products')
            ->addColumn('category_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('product_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addIndex(
                $this->index('category_id')
                    ->setName('category_id')
            )
            ->addIndex(
                $this->index('product_id')
                    ->setName('product_id')
            )
            ->create();

        $this->table('product_images')
            ->addColumn('product_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('filename', 'string', [
                'default' => null,
                'limit' => 4096,
                'null' => false,
            ])
            ->addIndex(
                $this->index('product_id')
                    ->setName('product_id')
            )
            ->create();

        $this->table('products')
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => 64,
                'null' => false,
            ])
            ->addColumn('purchase_price', 'decimal', [
                'default' => null,
                'null' => false,
                'precision' => 9,
                'scale' => 2,
                'signed' => true,
            ])
            ->addColumn('sale_price', 'decimal', [
                'default' => null,
                'null' => false,
                'precision' => 9,
                'scale' => 2,
                'signed' => true,
            ])
            ->addColumn('supplier_email', 'string', [
                'default' => null,
                'limit' => 320,
                'null' => true,
            ])
            ->create();

        $this->table('categories_products')
            ->addForeignKey(
                $this->foreignKey('product_id')
                    ->setReferencedTable('products')
                    ->setReferencedColumns('id')
                    ->setOnDelete('RESTRICT')
                    ->setOnUpdate('RESTRICT')
                    ->setName('categories_products_ibfk_2')
            )
            ->addForeignKey(
                $this->foreignKey('category_id')
                    ->setReferencedTable('categories')
                    ->setReferencedColumns('id')
                    ->setOnDelete('RESTRICT')
                    ->setOnUpdate('RESTRICT')
                    ->setName('categories_products_ibfk_1')
            )
            ->update();

        $this->table('product_images')
            ->addForeignKey(
                $this->foreignKey('product_id')
                    ->setReferencedTable('products')
                    ->setReferencedColumns('id')
                    ->setOnDelete('RESTRICT')
                    ->setOnUpdate('RESTRICT')
                    ->setName('product_images_ibfk_1')
            )
            ->update();
    }

    /**
     * Down Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/phinx/0/en/migrations.html#the-down-method
     *
     * @return void
     */
    public function down(): void
    {
        $this->table('categories_products')
            ->dropForeignKey(
                'product_id'
            )
            ->dropForeignKey(
                'category_id'
            )->save();

        $this->table('product_images')
            ->dropForeignKey(
                'product_id'
            )->save();

        $this->table('articles')->drop()->save();
        $this->table('categories')->drop()->save();
        $this->table('categories_products')->drop()->save();
        $this->table('product_images')->drop()->save();
        $this->table('products')->drop()->save();
    }
}
