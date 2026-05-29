<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $data = [];

        // Check if the form was submitted via POST
        if ($this->request->is('post')) {
            // Grab the raw input data from the form
            $data['user_input'] = $this->request->getPost('username');
        }

        // Return our view and pass the data to it
        return view('profile', $data);
    }
}