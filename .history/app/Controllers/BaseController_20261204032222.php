<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    /**
     * Helper yang otomatis dimuat di semua controller dan view.
     * url  : base_url(), site_url(), url_to(), url_is()
     * form : csrf_field(), set_value(), old() (sesuai HOL)
     * shop : rupiah(), status_badge(), cart_count()
     */
    protected $helpers = ['url', 'form', 'shop'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }
}
