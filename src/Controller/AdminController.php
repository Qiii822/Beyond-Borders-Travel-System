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
        $user = $this->request->getAttribute('identity');

        if (!$user) {
            throw new ForbiddenException('You are not authorised.');
        }

        if ($user->roles !== 'admin') {
            throw new ForbiddenException('Admin access only.');
        }
    }

    public function content()
    {
        $user = $this->request->getAttribute('identity');

        if (!$user) {
            throw new ForbiddenException('You are not authorised.');
        }

        if ($user->roles !== 'admin') {
            throw new ForbiddenException('Admin access only.');
        }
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
            foreach ($data as $slug => $value) {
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
