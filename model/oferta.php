<?php
    namespace model;
    
    class Oferta {
        private $id;
        private $fecha_oferta;
        private $fecha_fin_oferta;
        private $empresa_id;

        public function __construct($id = null, $fecha_oferta = null, $fecha_fin_oferta = null, $empresa_id = null){
            $this->id = $id;
            $this->fecha_oferta = $fecha_oferta;
            $this->fecha_fin_oferta = $fecha_fin_oferta;
            $this->empresa_id = $empresa_id;
        }

        public function getId() {
            return $this->id;
        }

        public function getFechaOferta() {
            return $this->fecha_oferta;
        }

        public function getFechaFinOferta() {
            return $this->fecha_fin_oferta;
        }

        public function getEmpresaId() {
            return $this->empresa_id;
        }

        public function setId($id) {
            $this->id = $id;
        }

        public function setFechaOferta($fecha_oferta) {
            $this->fecha_oferta = $fecha_oferta;
        }

        public function setFechaFinOferta($fecha_fin_oferta) {
            $this->fecha_fin_oferta = $fecha_fin_oferta;
        }

        public function setEmpresaId($empresa_id) {
            $this->empresa_id = $empresa_id;
        }
    }
?>