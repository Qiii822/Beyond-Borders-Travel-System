<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Core\Configure;
use Cake\Mailer\Mailer;
use Cake\Http\Exception\ForbiddenException;

/**
 * Enquiries Controller
 *
 * @property \App\Model\Table\EnquiriesTable $Enquiries
 */
class EnquiriesController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();

        // Load Turnstile component for CAPTCHA
        $this->loadComponent('Turnstile');

        $this->Authentication->addUnauthenticatedActions(['add']);
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $user = $this->request->getAttribute('identity');

        if (!$user || $user->roles !== 'admin') {
            throw new ForbiddenException('Admin access only.');
        }

        $query = $this->Enquiries->find();

        $search = $this->request->getQuery('search');
        if (!empty($search)) {
            $query = $query->where([
                'OR' => [
                    'Enquiries.first_name LIKE' => '%' . $search . '%',
                    'Enquiries.last_name LIKE' => '%' . $search . '%',
                    'Enquiries.email LIKE' => '%' . $search . '%',
                ]
            ]);
        }

        $enquiries = $this->paginate($query);

        $this->set(compact('enquiries'));
    }

    /**
     * View method
     *
     * @param string|null $id Enquiry id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $enquiry = $this->Enquiries->get($id, contain: []);
        $this->set(compact('enquiry'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $enquiry = $this->Enquiries->newEmptyEntity();
        if ($this->request->is('post')) {
            // All data from the view template form are being patched against the new Enquiry entity
            // except 'email_sent' field as we don't want users to tamper with a field for internal-use
            $enquiry = $this->Enquiries->patchEntity($enquiry, $this->request->getData());
            $enquiry->user_id = 1;
            $enquiry->date = date('Y-m-d H:i:s');

            // Validate Turnstile response with CloudFlare
            $turnstileToken = $this->request->getData('cf-turnstile-response');
            if ($turnstileToken) {
                $turnstileResponse = $this->Turnstile->validateTurnstile($turnstileToken, $this->request->clientIp());
                // On failed validation, send user back to reset password page and try again
                if (!$turnstileResponse || !$turnstileResponse['success']) {
                    $this->log('Turnstile Response Error: ' . json_encode($turnstileResponse));
                    $this->Flash->error('CAPTCHA challenge failed. Please try again.');

                    $this->set(compact('enquiry')); // Need to return the $user entity so the form is autofilled

                    return $this->render(); // Skip the rest of the controller and render the view
                }
            }

            if ($this->Enquiries->save($enquiry)) {
                /*
            * Email notification - uncomment this block when a real admin email is configured.
            * To enable:
            *   1. Set 'to' and 'from' in config/app_local.php under 'EnquiryMail'
            *   2. Configure a real SMTP server under 'EmailTransport' in config/app_local.php
            *   3. Uncomment the block below
            */

                /*
                // Send email
                $mailer = new Mailer('default');
                // Setup email parameters
                $mailer
                    ->setEmailFormat('html')
                    ->setTo(Configure::read('EnquiryMail.to'))
                    ->setFrom(Configure::read('EnquiryMail.from'))
                    ->setReplyTo($enquiry->email)
                    ->setSubject('New enquiry from ' . h($enquiry->first_name) . ' ' . h($enquiry->last_name) . ' <' . h($enquiry->email) . '>')
                    ->viewBuilder()
                    ->disableAutoLayout()
                    ->setTemplate('enquiry');

                // Send data to the email template
                $mailer->setViewVars([
                    'content' => $enquiry->message,
                    'full_name' => $enquiry->first_name . ' ' . $enquiry->last_name,
                    'created' => $enquiry->date,
                    'email' => $enquiry->email,
                    'id' => $enquiry->id,
                ]);
                //Send email
                $email_result = $mailer->deliver();

                if ($email_result) {
                    // Notice that the value of 'email_sent' is directly modified against the entity, instead of
                    // being patched using patchEntity()? Means this change is immune from the accessibility
                    // settings in Enquiries Model's entity file.
                    $enquiry->email_sent = $email_result ? true : false;
                    $this->Enquiries->save($enquiry);
                    $this->Flash->success(__('Thank you for your enquiry. We will get back to you as soon as possible!'));
                } else {
                    $this->Flash->error(__('Email failed to send. Please check the enquiry in the system later. ')); // Should update message to be more user friendly
                }
                */

                // Enquiry saved successfully - email notification is disabled for now
                $this->Flash->success(__('Thank you for your enquiry. We will get back to you as soon as possible!'));
                return $this->redirect(['action' => 'add']);
            }
            $this->Flash->error(__('The enquiry could not be saved. Please, try again.'));
        }
        $this->set(compact('enquiry'));
    }

    /**
     * Mark as sent method
     *
     * @param string|null $id Enquiry id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function mark($id = null)
    {
        $enquiry = $this->Enquiries->get($id);
        if ($enquiry->email_sent) {
            $this->Flash->error(__('This enquiry is already marked as sent. '));
        } else {
            $enquiry->email_sent = true;
            if ($this->Enquiries->save($enquiry)) {
                $this->Flash->success(__('The enquiry has been marked as sent.'));
            } else {
                $this->Flash->error(__('The enquiry could not be marked as sent. Please, try again.'));
            }
        }

        return $this->redirect(['action' => 'index']);
    }
    /**
     * Delete method
     *
     * @param string|null $id Enquiry id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $enquiry = $this->Enquiries->get($id);
        if ($this->Enquiries->delete($enquiry)) {
            $this->Flash->success(__('The enquiry has been deleted.'));
        } else {
            $this->Flash->error(__('The enquiry could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
