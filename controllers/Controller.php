<?php
/*  
    Clasa de baza pentru TOATE controllerele aplicatiei (mai putin ApiController)
    abstract = nu poate fi instantiata direct, doar mostenita
    Convention: <Nume>Controller -> <Nume>Model + <Nume>View

*/
abstract class Controller{
    protected $model;  // referinta la modelul asociat (date + logica BD)
    protected $view;   // referinta la view-ul asociat (randare HTML)

    /*  
        Constructorul mosteneste de subclase si creeaza automat Model + View
        Folosind numele clasei curente prin get_class($this) - vede subclasa reala, nu Controller
        
    */
    public function __construct(){

        // Construim numele Model-ului: "IndexController" -> "IndexModel"
        $numeModel = str_replace("Controller", "Model", get_class($this));

        // Instantiere dinamica: PHP citeste valoarea variabilei ca nume de clasa
        // Autoload-ul incarca automat fisierul din models/
        $this->model = new $numeModel;

        // Construim numele View-ului: "IndexController" -> "IndexView"
        $numeView = str_replace("Controller", "View", get_class($this));
        $this->view = new $numeView;
    }
}