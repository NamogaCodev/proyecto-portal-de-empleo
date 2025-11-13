<?php
    namespace model;

    class Alumno {
        private $id;
        private $nombre;
        private $apellidos;
        private $direccion;
        private $foto;
        private $cv;
        private $user_id;

        public function __construct($id = null, $nombre = null, $apellidos = null, $direccion = null, $foto = null, $cv = null, $user_id = null){
            $this->id = $id;
            $this->nombre = $nombre;
            $this->apellidos = $apellidos;
            $this->direccion = $direccion;
            $this->foto = $foto;
            $this->cv = $cv;
            $this->user_id = $user_id;
        }

        public function getId() {
            return $this->id;
        }

        public function getNombre() {
            return $this->nombre;
        }

        public function getApellidos() {
            return $this->apellidos;
        }

        public function getDireccion() {
            return $this->direccion;
        }

        public function getFoto() {
            return $this->foto;
        }

        public function getCv() {
            return $this->cv;
        }

        public function getUserId() {
            return $this->user_id;
        }

        public function setId($id) {
            $this->id = $id;
        }

        public function setNombre($nombre) {
            $this->nombre = $nombre;
        }

        public function setApellidos($apellidos) {
            $this->apellidos = $apellidos;
        }

        public function setDireccion($direccion) {
            $this->direccion = $direccion;
        }

        public function setFoto($foto) {
            $this->foto = $foto;
        }

        public function setCv($cv) {
            $this->cv = $cv;
        }

        public function setUserId($user_id) {
            $this->user_id = $user_id;
        }
    }
?>