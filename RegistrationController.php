<?php

namespace Sheeya\Remindate\Controllers;

use Rakit\Validation\Validator;
use Twig\Environment;
use Sheeya\Remindate\Database;

class RegistrationController extends BaseController
{
    public function show(): void
    {
        $this->render('register');
    }
    public function register(): void
    {
        $validator=new Validator();
        $validation=$validator->validate(inputs: $_POST, rules: [
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6',
            'confirmPassword' => 'required|same:password',
            'terms' => 'required'
        ]);

        if($validation->fails()) 
        {
            $errors = $validation->errors();
            $this->render(filename: 'register',data:[
                'errors'=>$errors->firstOfAll()
        ]);
        } 
        else
        {
            //save to database
            $database=new Database();
            $name=$_POST['name'];
            $email=$_POST['email'];
            $password=$_POST['password'];
            $result=$database->query(sql:"INSERT INTO users(name,email,password) values (?,?,?)",data:[$name,$email,$password]);

            if($result)
            {
                //login page
                header(header:'Location:/login');
            }
            else
            {
                //register page
                
            }
        }
    }
}