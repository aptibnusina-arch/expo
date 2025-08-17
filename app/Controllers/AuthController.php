<?php

namespace App\Controllers;

use App\Models\AuthModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
class AuthController extends ResourceController
{
    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        //
    }

    /**
     * Return the properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function show($id = null)
    {
        //
    }

    /**
     * Return a new resource object, with default properties.
     *
     * @return ResponseInterface
     */
    public function new()
    {
        //
    }

    /**
     * Create a new resource object, from "posted" parameters.
     *
     * @return ResponseInterface
     */
    public function create()
    {
        //
    }

    /**
     * Return the editable properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function edit($id = null)
    {
        //
    }

    /**
     * Add or update a model resource, from "posted" properties.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function update($id = null)
    {
        //
    }

    /**
     * Delete the designated resource object from the model.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function delete($id = null)
    {
        //
    }

    public function login() {
        $model = new AuthModel();
        $id_usaha = $this->request->getVar('id_usaha');
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        $user = $model->where('apt_id', $id_usaha)
                      ->where('username', $username)
                      ->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return $this->fail(['message' => 'Invalid credentials'], 401);
        }

        $payload = [
            "iss" => "ci4-api",
            "iat" => time(),
            "exp" => time() + 3600, // 1 jam
            "data" => [
                "id"       => $user['id_apotek'],
                "id_usaha" => $user['apt_id'],
                "username" => $user['username']
            ]
        ];

        $token = JWT::encode($payload, getenv('JWT_SECRET'), 'HS256');

        return $this->respond([
            'status' => 'success',
            'token' => $token
        ]);
    }
}