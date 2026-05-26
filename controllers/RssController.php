<?php
    header('Content-Type: application/rss+xml; charset=UTF-8');
    date_default_timezone_set('Europe/Bucharest');
    require_once  __DIR__ . "/Controller.php";
    class RssController extends Controller{
        private $items;
        private $CLASSAMENT_LINK = "http://localhost/Proiect-Tehnologii-Web/clasament";
        private $clasamentFeedLink = "http://localhost/Proiect-Tehnologii-Web/api/rss/clasament";

        public function __construct($action="clasament", $count=10){
            parent::__construct();
            
            if($action=="clasament"){
                $this->buildClasamentRss($count, $this->clasamentFeedLink);
            }
        }

        public function buildClasamentRss($count, $feedLink){
            $this->items = $this->model->getClasamentData($count);
            $xml = new XMLWriter();
            $xml->openMemory();
            $xml->startDocument('1.0', 'UTF-8');

            $xml->startElement('rss');
            $xml->writeAttribute('version', '2.0');

                $xml->startElement('channel');
                    $xml->writeElement('title', 'Clasament GaT - Gardening Tutor');
                    $xml->writeElement('link', $this->CLASSAMENT_LINK);
                    $xml->writeElement('description', 'Top utilizatori GaT');
                    $xml->writeElement('pubDate', date(DATE_RSS));

                    $pozitie = 1;
                    foreach ($this->items as $item) {
                        $xml->startElement('item');
                            $xml->writeElement('title', $pozitie . '. ' . $item['username'] . ' - ' 
                                                . $item['puncte'] . ' puncte');
                            $xml->writeElement('description', $item['username'] . ' se afla pe pozitia ' 
                                                . $pozitie . ' in clasamentul GaT');
                            $xml->writeElement('link', $this->CLASSAMENT_LINK);

                            $xml->startElement('guid');
                                $xml->writeAttribute('isPermaLink', 'false');
                                $xml->text('clasament-GaT-' . $pozitie . '-'. $item['id_user']);
                            $xml->endElement();

                        $xml->endElement();
                        $pozitie++;
                    }

                    $xml->endElement(); 
                $xml->endElement(); 
            $xml->endDocument();

            echo $xml->outputMemory();
            exit();
    

        }
    }
