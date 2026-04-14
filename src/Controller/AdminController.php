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

        // ❌ not logged in
        if (!$user) {
            throw new ForbiddenException('You are not authorised.');
        }

        // ❌ not admin
        if ($user->roles !== 'admin') {
            throw new ForbiddenException('Admin access only.');
        }
    }
}
