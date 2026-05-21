<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\ForbiddenException;

class AdminController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();

        // must be logged in
        $this->Authentication->addUnauthenticatedActions([]);
    }

    public function dashboard()
    {
        $this->requireAdmin();
    }

    public function content()
    {
        $this->requireAdmin();
    }

    public function siteSettings()
    {
        $user = $this->request->getAttribute('identity');

        if (!$user || $user->roles !== 'admin') {
            throw new ForbiddenException('Admin access only.');
        }

        $contentBlocks = $this->fetchTable('ContentBlocks.ContentBlocks');

        if ($this->request->is(['post', 'put'])) {
            $data = $this->request->getData();

            // Handle logo upload
            $logoFile = $this->request->getUploadedFile('logo_file');
            if ($logoFile && $logoFile->getError() === UPLOAD_ERR_OK) {
                $uploadPath = WWW_ROOT . 'img' . DS . 'logo.png';
                // Delete old logo first
                if (file_exists($uploadPath)) {
                    unlink($uploadPath);
                }
                $logoFile->moveTo($uploadPath);
            }

            foreach ($data as $slug => $value) {
                if ($slug === 'logo_file') continue;
                $block = $contentBlocks->findOrCreate(
                    ['slug' => $slug],
                    function ($entity) use ($slug, $value) {
                        $entity->parent = 'site';
                        $entity->label = ucwords(str_replace('_', ' ', $slug));
                        $entity->description = '';
                        $entity->type = 'text';
                        $entity->value = $value;
                    }
                );
                $block->value = $value;
                $contentBlocks->save($block);
            }
            $this->Flash->success('Site settings updated!');
            return $this->redirect(['action' => 'siteSettings']);
        }

        $blocks = $contentBlocks->find()->all()->indexBy('slug')->toArray();
        $this->set(compact('blocks'));
    }
}
