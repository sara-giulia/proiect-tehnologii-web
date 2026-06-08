<?php
    header('Content-Type: application/rss+xml; charset=UTF-8');
    date_default_timezone_set('Europe/Bucharest');
    require_once  __DIR__ . "/Controller.php";
    class RssController extends Controller{
        private $items;
        private $CLASSAMENT_LINK;
        private $clasamentFeedLink;
        
        /* 
            Responsabil de construirea Feedului RSS. Momentan, are suport doar pentru clasament. Numarul de utilizatori preluati din
            clasament este dat de variabila `$count`, primita din apel. By default, este 10;

        */

        public function __construct($action="clasament", $count=10){
            parent::__construct();
            // Link-ul catre clasament
            $this->CLASSAMENT_LINK = app_absolute_url('/clasament');

            //Linkul catre serviciul web apelat
            $this->clasamentFeedLink = app_absolute_url('/api/rss/clasament');
            
            if($action=="clasament"){
                $this->buildClasamentRss($count, $this->clasamentFeedLink);
            }
        }

        /* 
            Folosind XML Writter, se construieste xml-ul echivalent feed-ului RSS, care va fi afisat pe pagina

        */
        // Creeaza fluxul RSS pentru clasament folosind XMLWriter. Un RSS valid are
        // un document XML cu elementul radacina <rss version="2.0">, in interiorul
        // caruia se afla un singur <channel>. Canalul descrie feed-ul prin elemente
        // precum <title>, <link>, <description> si <pubDate>, iar continutul publicat
        // este reprezentat prin mai multe elemente <item>. Fiecare item din acest
        // feed contine titlul pozitiei din clasament, o descriere, link-ul catre
        // pagina de clasament si un <guid> stabil, astfel incat cititoarele RSS sa
        // poata identifica intrarile. La final, XML-ul este trimis direct ca raspuns.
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
