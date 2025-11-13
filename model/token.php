<?php
    namespace model;

    class Token {
        private $id;
        private $token;
        private $fecha_creacion;
        private $fecha_expiracion;
        private $activo;

        public function __construct($id = null, $token = null, $fecha_creacion = null, $fecha_expiracion = null, $activo = null){
            $this->id = $id;
            $this->token = $token;
            $this->fecha_creacion = $fecha_creacion;
            $this->fecha_expiracion = $fecha_expiracion;
            $this->activo = $activo;
        }

        public function getId() {
            return $this->id;
        }

        public function getToken() {
            return $this->token;
        }

        public function getFechaCreacion() {
            return $this->fecha_creacion;
        }

        public function getFechaExpiracion() {
            return $this->fecha_expiracion;
        }

        public function getActivo() {
            return $this->activo;
        }

        public function setId($id) {
            $this->id = $id;
        }

        public function setToken($token) {
            $this->token = $token;
        }

        public function setFechaCreacion($fecha_creacion) {
            $this->fecha_creacion = $fecha_creacion;
        }

        public function setFechaExpiracion($fecha_expiracion) {
            $this->fecha_expiracion = $fecha_expiracion;
        }

        public function setActivo($activo) {
            $this->activo = $activo;
        }
    }
?>