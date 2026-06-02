<?php

// Toate fisierele .tpl din templates/ sunt procesate prin aceasta clasa
class View {

    // Citeste un fisier template si returneaza HTML-ul final cu datele inlocuite
    public function renderTemplate($file, $data = []) {
        $data = array_merge([
            'base_path' => function_exists('app_base_path') ? app_base_path() : '',
        ], $data);
        $content = file_get_contents($file);             // citim continutul brut
        return $this->processTemplate($content, $data);  // procesam placeholder-urile
    }

    // Procesarea propriu-zisa
    protected function processTemplate($content, $data) {
        // {{#include path}} - include alte template-uri inainte de orice altceva
        $templatesDir = dirname(__DIR__) . '/templates/';
        $content = preg_replace_callback(
            '/\{\{#include ([^}]+)\}\}/',                     // regex: {{#include cale}}
            function ($matches) use ($templatesDir) {
                $path = $templatesDir . trim($matches[1]);    // construim calea absoluta
                return file_exists($path) ? file_get_contents($path) : '';  // includem sau gol
            },
            $content
        );

        // {{{var}}}
        // Folosit pentru HTML construit pe server
        foreach ($data as $key => $value) {
            if (!is_array($value)) {  // sarim peste array-uri (ele sunt pentru foreach)
                $content = str_replace('{{{' . $key . '}}}', (string)($value ?? ''), $content);
            }
        }

        // {{#foreach items}} ... {{/foreach}} - loop-uri
        $content = $this->expandForeach($content, $data);

        // {{#if var}} ... {{else}} ... {{/if}} - conditii
        // Loop pentru a procesa if-uri imbricate (max 20 nivele - protectie anti-bucla)
        $max = 20;
        while ($max-- > 0 && preg_match('/\{\{#if \w+\}\}/', $content)) {
            $content = preg_replace_callback(
                // Regex: prinde if/else/endif fara sa "sara" peste if-uri imbricate
                '/\{\{#if (\w+)\}\}((?:(?!\{\{#if ).)*?)(?:\{\{else\}\}((?:(?!\{\{#if ).)*?))?\{\{\/if\}\}/s',
                function ($matches) use ($data) {
                    $value = $data[$matches[1]] ?? '';
                    return $value ? $matches[2] : ($matches[3] ?? '');
                },
                $content
            );
        }

        // {{var}} - substituire CU escape HTML (protectie XSS)
        // Mereu folosit pentru date de la utilizator - converteste <, >, &, " in entitati HTML
        foreach ($data as $key => $value) {
            if (!is_array($value)) {
                $escaped = htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
                $content = str_replace('{{' . $key . '}}', $escaped, $content);
            }
        }

        return $content;
    }

    // Procesare foreach manuala (nu regex) pentru a suporta loop-uri IMBRICATE
    private function expandForeach($content, $data) {
        $result = '';
        $pos    = 0;
        $len    = strlen($content);

        while ($pos < $len) {
            // Cautam urmatorul {{#foreach
            $start = strpos($content, '{{#foreach ', $pos);
            if ($start === false) {
                $result .= substr($content, $pos);  // nu mai sunt foreach-uri, adaugam restul
                break;
            }

            $result .= substr($content, $pos, $start - $pos);  // adaugam tot ce e inainte de foreach

            // Extragem numele variabilei: {{#foreach NUME}}
            $nameStart = $start + 11;  // 11 = lungimea "{{#foreach "
            $nameEnd   = strpos($content, '}}', $nameStart);
            $varname   = substr($content, $nameStart, $nameEnd - $nameStart);
            $bodyStart = $nameEnd + 2;  // dupa "}}"

            // Cautam {{/foreach}} corespunzator, urmarind adancimea pentru nesting
            $depth     = 1;
            $searchPos = $bodyStart;
            $closePos  = null;

            while ($searchPos < $len && $depth > 0) {
                $nextOpen  = strpos($content, '{{#foreach ', $searchPos);
                $nextClose = strpos($content, '{{/foreach}}', $searchPos);

                if ($nextClose === false) break;  // template malformat - nu exista inchidere

                if ($nextOpen !== false && $nextOpen < $nextClose) {
                    // Urmatorul lucru e un foreach IMBRICAT - crestem adancimea
                    $depth++;
                    $searchPos = $nextOpen + 11;
                } else {
                    // Urmatorul lucru e o inchidere - scadem adancimea
                    $depth--;
                    if ($depth === 0) {
                        // Am gasit perechea corecta pentru foreach-ul nostru
                        $closePos = $nextClose;
                        $body     = substr($content, $bodyStart, $closePos - $bodyStart);
                        $pos      = $closePos + 12;  // 12 = lungimea "{{/foreach}}"

                        // Pentru fiecare element din array, randam body-ul recursiv
                        // Item-ul curent devine "data" pentru sub-procesare
                        $items = $data[$varname] ?? [];
                        foreach ($items as $item) {
                            $result .= $this->processTemplate($body, $item);
                        }
                        break;
                    }
                    $searchPos = $nextClose + 12;
                }
            }

            // Daca nu am gasit inchidere (template malformat), pastram textul ca atare si avansam
            if ($closePos === null) {
                $result .= '{{#foreach ' . $varname . '}}';
                $pos = $bodyStart;
            }
        }

        return $result;
    }
}
