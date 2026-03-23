 <?php 

class Router {

    public function handleRequest(): void {

        $ctrl = new PageController();

        if (!isset($_GET["route"])) {
            $ctrl->accueil();
            return;
        }

        switch ($_GET["route"]) {

            case "nos-tarifs":
                $ctrl->tarif();
                break;

            default:
                $ctrl->notFound();
                break;
        }
    }
}




?>