<?php

class GradinaView {

    public function render($username, $user_id) {
        $data = [
            'user_id'  => $user_id,
            'username' => htmlspecialchars($username ?? '')
        ];
        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'gradina.tpl', $data);
    }

    private function renderTemplate($file, $data = []) {
        $content = file_get_contents($file);
        return $this->processTemplate($content, $data);
    }

    private function processTemplate($content, $data) {
        $content = $this->expandForeach($content, $data);

        $max = 20;
        while($max-- > 0 && preg_match('/\{\{#if \w+\}\}/', $content)) {
            $content = preg_replace_callback(
                '/\{\{#if (\w+)\}\}((?:(?!\{\{#if ).)*?)(?:\{\{else\}\}((?:(?!\{\{#if ).)*?))?\{\{\/if\}\}/s',
                function($matches) use ($data) {
                    $value = $data[$matches[1]] ?? '';
                    return $value ? $matches[2] : ($matches[3] ?? '');
                },
                $content
            );
        }

        foreach($data as $key => $value) {
            if(!is_array($value)) {
                $content = str_replace('{{' . $key . '}}', (string)($value ?? ''), $content);
            }
        }

        return $content;
    }

    // parser care gaseste {{/foreach}} corespunzator, gestionand foreach-uri imbricate
    private function expandForeach($content, $data) {
        $result = '';
        $pos    = 0;
        $len    = strlen($content);

        while($pos < $len) {
            $start = strpos($content, '{{#foreach ', $pos);
            if($start === false) {
                $result .= substr($content, $pos);
                break;
            }

            $result .= substr($content, $pos, $start - $pos);

            $nameStart = $start + 11;
            $nameEnd   = strpos($content, '}}', $nameStart);
            $varname   = substr($content, $nameStart, $nameEnd - $nameStart);
            $bodyStart = $nameEnd + 2;

            // numara nivelurile de imbricare pentru a gasi {{/foreach}} corect
            $depth     = 1;
            $searchPos = $bodyStart;
            $closePos  = null;

            while($searchPos < $len && $depth > 0) {
                $nextOpen  = strpos($content, '{{#foreach ', $searchPos);
                $nextClose = strpos($content, '{{/foreach}}', $searchPos);

                if($nextClose === false) break;

                if($nextOpen !== false && $nextOpen < $nextClose) {
                    $depth++;
                    $searchPos = $nextOpen + 11;
                } else {
                    $depth--;
                    if($depth === 0) {
                        $closePos  = $nextClose;
                        $body      = substr($content, $bodyStart, $closePos - $bodyStart);
                        $pos       = $closePos + 12;

                        $items = $data[$varname] ?? [];
                        foreach($items as $item) {
                            $result .= $this->processTemplate($body, $item);
                        }
                        break;
                    }
                    $searchPos = $nextClose + 12;
                }
            }

            if($closePos === null) {
                $result .= '{{#foreach ' . $varname . '}}';
                $pos = $bodyStart;
            }
        }

        return $result;
    }
}
