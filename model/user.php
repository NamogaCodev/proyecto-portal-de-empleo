<?php
    namespace model;

    class User {
        private $id;
        private $user_name;
        private $password;
        private $rol_id;

        public function __construct($id = null, $user_name = null, $password = null, $rol_id = null){
            $this->id = $id;
            $this->user_name = $user_name;
            $this->password = $password;
            $this->rol_id = $rol_id;
        }

        /*GETTERS Y SETTERS*/

        public function getId() {
            return $this->id;
        }

        public function getUserName() {
            return $this->user_name;
        }

        public function getPassword() {
            return $this->password;
        }

        public function getRolId() {
            return $this->rol_id;
        }

        public function setId($id) {
            $this->id = $id;
        }

        public function setUserName($user_name) {
            $this->user_name = $user_name;
        }

        public function setPassword($password) {
            $this->password = $password;
        }

        public function setRolId($rol_id) {
            $this->rol_id = $rol_id;
        }
    }
?>