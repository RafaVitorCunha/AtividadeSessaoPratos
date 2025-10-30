<?php
    require_once(__DIR__ . "/../util/config.php");
    require_once(__DIR__ . "/../model/Prato.php");

    class PratoService {
        private function iniciarSessao () {
            if(session_status() != PHP_SESSION_ACTIVE) {
                session_start();
            }
        }

        public function salvarPratoSession (Prato $prato) {
            $this->iniciarSessao();
            
            if(isset($_SESSION[SESSAO_PRATOS])) {
                //Retornar um erro
                return "A sessão já foi criada!";
            } else {
                $pratos = array($prato);
                $_SESSION[SESSAO_PRATOS] = $pratos;
            }            
        }

        public function incluirPratoSession(Prato $prato) {
            $this->iniciarSessao();
            if(isset($_SESSION[SESSAO_PRATOS])) {
                $pratos = $_SESSION[SESSAO_PRATOS];
                array_push($pratos, $prato);
                $_SESSION[SESSAO_PRATOS] = $pratos;
                return "";
            } else {
                return "A sessão ainda não foi criada!";
            }            
        }

        public function apagarDadosSessao() {
            $this->iniciarSessao();
            session_unset(); #Remove os dados da sessão.
            session_destroy(); #Destroi/Apaga a sessão.
        }

        public function buscarPratosSession() {
            $this->iniciarSessao();
            
            if(isset($_SESSION[SESSAO_PRATOS])) {
                return $_SESSION[SESSAO_PRATOS];
            }

            return array();
        }
    }
?>