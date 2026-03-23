 <?php 

class Router {

    public function handleRequest(): void {

        $ctrl = new PageController();

        if (!isset($_GET["route"])) {
            $ctrl->home();
            return;
        }

        switch ($_GET["route"]) {

            case "a-propos":
                $ctrl->about();
                break;
                
             case "contact" : 
                  $ctrl->contact();
                  break;
                  

            default:
                $ctrl->notFound();
                break;
        }
    }
}




?>