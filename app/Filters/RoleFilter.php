<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $requiredRoles = is_array($arguments) ? array_map('strval', $arguments) : array_filter([trim((string) $arguments)]);
        $currentRole = (string) session('user_role');
        $path = trim($request->getUri()->getPath(), '/');
        $adminLogin = '/admin/login';

        if ($currentRole === '') {
            $target = in_array('admin', $requiredRoles, true) ? '/admin/login' : '/login';
            return redirect()->to($target)->with('error', 'Veuillez vous connecter en administrateur.');
        }

        if ($requiredRoles !== [] && ! in_array($currentRole, $requiredRoles, true)) {
            return redirect()->to('/dashboard')->with('error', 'Accès refusé.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}