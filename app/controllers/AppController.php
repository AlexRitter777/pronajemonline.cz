<?php

namespace app\controllers;

use app\Support\Account;
use app\Support\AppModel;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use pronajem\base\Controller;
use pronajem\libs\CSRF;

class AppController extends Controller {

    public function __construct()
    {

        if(!is_user_logged_in()){
            throw new \Exception('Stránka není nalezená', 404);
        }


//        if (preg_match('#Edit$#', $route['action'])){
//           $this->view = str_replace('edit', '', strtolower($route['action']));
//       } else {
//           $this->view = strtolower($route['action']);
//       }

        CSRF::cleanup();

        new AppModel();
    }

    public function savemodalAction(){

        if (!is_user_logged_in()) {
            redirect('/user/login');
        }

        $response = [];

        $userID = $_SESSION['user_id'];

        //check if it is an ajax request and data was sent in POST
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            if (strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest' && $_SERVER['REQUEST_METHOD'] === 'POST') {

                $data = $_POST;
                $account = new Account();
                $formName = $account->getFormName();
                $recordId = $account->saveData($formName, $data, $userID);
                $newRecord = $account->getRecordById($recordId, $formName, $userID);
                $response["{$formName}ID"] = $recordId;
                $response["{$formName}Name"] = $newRecord->name;
                $response["{$formName}Address"] = $newRecord->address;
                if($newRecord->account) {
                    $response["{$formName}Account"] =  $newRecord->account;
                }

                echo json_encode($response);
                die;

            }

            redirect('/user/account');
        }

        redirect('/user/account');


    }


    /**
     * Validates if the HTTP request is an AJAX request with the specified method.
     *
     * @param string $method
     * @throws Exception
     */
    protected function validateHttpRequest(string $method = 'POST'){
        if(!isset($_SERVER['HTTP_X_REQUESTED_WITH'])){
            throw new Exception('Page is not found', 404);
        }
        if(strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) !== 'xmlhttprequest' && $_SERVER['REQUEST_METHOD'] !== $method){
           http_response_code(404);
           echo json_encode(['error' => 'Page is not found']);
           exit();
        }
    }

    protected function showRecordNotFoundError($recordType, $isAdmin = false){
        $user = $isAdmin ? 'admin' : 'user';
        $_SESSION[$user . '_error'] = ucfirst($recordType) . 'nebyl/nebyla nalezen!';
        redirect('/' . $isAdmin . '/error');
    }



}

