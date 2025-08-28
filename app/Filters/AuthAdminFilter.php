<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthAdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {   
        $isLogin = "";
        if(!empty(\Config\Services::request()->uri->getSegment(2))){
            $isLogin = \Config\Services::request()->uri->getSegment(2);
        }
        // Check Page is not Login Page
        if($isLogin != "login") {
            // Check session
            if (session()->get('username') == "") {
                return redirect()->to(base_url('/admin/login'))->with('error', "Invalid Credential");
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here
    }
}
