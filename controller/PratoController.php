<?php
    require_once(__DIR__ . "/../model/Prato.php");
    require_once(__DIR__ . "/../service/PratoService.php");

    class PratoController {
        private PratoService $pratoService;

        public function __construct() {
            $this->pratoService = new PratoService();
        }

        public function apagarSessao() {
            return $this->pratoService->apagarDadosSessao();
        }

        public function salvarPratoSession(Prato $prato) {
            return $this->pratoService->salvarPratoSession($prato);
        }

        public function buscarPratosSession() {
            return $this->pratoService->buscarPratosSession();
        }
        
        public function incluirPratoSession(Prato $prato) {
            return $this->pratoService->incluirPratoSession($prato);
        }

    }