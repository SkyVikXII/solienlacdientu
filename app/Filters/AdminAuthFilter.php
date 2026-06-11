<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AdminAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if (!$session->has('logged_in') || $session->get('role') !== 'admin') {
            // Check if the request is an API call
            if (strpos($request->getUri()->getPath(), 'api/') !== false) {
                // For API requests, return a JSON error response
                $response = service('response');
                return $response->setStatusCode(403)->setJSON([
                    'status' => 'error',
                    'message' => 'Bạn không có quyền truy cập tài nguyên này.'
                ]);
            } else {
                // For web requests, redirect to the login page with an error message
                return redirect()->to('/login')->with('error', 'Bạn không có quyền truy cập trang này. Vui lòng đăng nhập với tư cách quản trị viên.');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing here
    }
}
