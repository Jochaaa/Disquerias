<?php
require_once 'models/AlbumModel.php';
require_once 'views/ApiView.php';

class ApiAlbumController {
    private $model;
    private $view;

    public function __construct() {
        $this->model = new AlbumModel();
        $this->view = new ApiView();
    }

    public function getAlbumes($params = null) {
        $sort = $_GET['sort'] ?? 'nombre_album';
        $order = $_GET['order'] ?? 'ASC';

        $albumes = $this->model->getAllAlbumes($sort, $order);
        $this->view->response($albumes, 200);
    }

    public function getAlbum($params) {
        $id = $params[':ID'];
        $album = $this->model->get($id);

        if ($album) {
            $this->view->response($album, 200);
        } else {
            $this->view->response("El álbum con el id=$id no existe", 404);
        }
    }

    public function createAlbum($params = null) {
        $body = $this->getBody();

        if (empty($body->nombre_album) || empty($body->lanzamiento_album) || empty($body->ID_autor)) {
            $this->view->response("Faltan datos obligatorios", 400);
            return;
        }

        $canciones = $body->cantidad_canciones ?? 0;
        $genero = $body->genero_album ?? 'Desconocido';

        $id = $this->model->insertAlbum($body->nombre_album, $body->lanzamiento_album, $canciones, $genero, $body->ID_autor);
        
        if ($id) {
            $this->view->response("El álbum se insertó con el id=$id", 201);
        } else {
            $this->view->response("Error al insertar el álbum", 500);
        }
    }

    public function updateAlbum($params) {
        $id = $params[':ID'];
        $album = $this->model->get($id);

        if ($album) {
            $body = $this->getBody();
            
            if (empty($body->nombre_album) || empty($body->lanzamiento_album) || empty($body->ID_autor)) {
                $this->view->response("Faltan datos obligatorios", 400);
                return;
            }

            $canciones = $body->cantidad_canciones ?? $album->cantidad_canciones;
            $genero = $body->genero_album ?? $album->genero_album;

            $this->model->updateAlbum($id, $body->nombre_album, $body->lanzamiento_album, $canciones, $genero, $body->ID_autor);
            $this->view->response("El álbum id=$id se actualizó correctamente", 200);
        } else {
            $this->view->response("El álbum con el id=$id no existe", 404);
        }
    }

    private function getBody() {
        $bodyString = file_get_contents("php://input");
        return json_decode($bodyString);
    }
}