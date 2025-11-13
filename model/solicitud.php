<?php
    namespace model;

    class Solicitud {
        private $id;
        private $fecha_solicitud;
        private $finalizado;
        private $alumno_id;
        private $oferta_id;

        public function __construct($id = null, $fecha_solicitud = null, $finalizado = null, $alumno_id = null, $oferta_id = null){
            $this->id = $id;
            $this->fecha_solicitud = $fecha_solicitud;
            $this->finalizado = $finalizado;
            $this->alumno_id = $alumno_id;
            $this->oferta_id = $oferta_id;
        }

        public function getId() {
            return $this->id;
        }

        public function getFechaSolicitud() {
            return $this->fecha_solicitud;
        }

        public function getFinalizado() {
            return $this->finalizado;
        }

        public function getAlumnoId() {
            return $this->alumno_id;
        }

        public function getOfertaId() {
            return $this->oferta_id;
        }

        public function setId($id) {
            $this->id = $id;
        }

        public function setFechaSolicitud($fecha_solicitud) {
            $this->fecha_solicitud = $fecha_solicitud;
        }

        public function setFinalizado($finalizado) {
            $this->finalizado = $finalizado;
        }

        public function setAlumnoId($alumno_id) {
            $this->alumno_id = $alumno_id;
        }

        public function setOfertaId($oferta_id) {
            $this->oferta_id = $oferta_id;
        }
    }
?>