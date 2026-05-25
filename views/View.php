<?php

class View {

    public function renderTemplate($file, $data = []) {
        $content = file_get_contents($file);
        return $this->processTemplate($content, $data);
    }

    protected function processTemplate($content, $data) {
        // {{#include path}} — inline a partial template before any substitution
        $templatesDir = dirname(__DIR__) . '/templates/';
        $content = preg_replace_callback(
            '/\{\{#include ([^}]+)\}\}/',
            function ($matches) use ($templatesDir) {
                $path = $templatesDir . trim($matches[1]);
                return file_exists($path) ? file_get_contents($path) : '';
            },
            $content
        );

        // {{{var}}} — raw, unescaped (server-built HTML only)
        foreach ($data as $key => $value) {
            if (!is_array($value)) {
                $content = str_replace('{{{' . $key . '}}}', (string)($value ?? ''), $content);
            }
        }

        $content = $this->expandForeach($content, $data);

        $max = 20;
        while ($max-- > 0 && preg_match('/\{\{#if \w+\}\}/', $content)) {
            $content = preg_replace_callback(
                '/\{\{#if (\w+)\}\}((?:(?!\{\{#if ).)*?)(?:\{\{else\}\}((?:(?!\{\{#if ).)*?))?\{\{\/if\}\}/s',
                function ($matches) use ($data) {
                    $value = $data[$matches[1]] ?? '';
                    return $value ? $matches[2] : ($matches[3] ?? '');
                },
                $content
            );
        }

        // {{var}} — always HTML-escaped
        foreach ($data as $key => $value) {
            if (!is_array($value)) {
                $escaped = htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
                $content = str_replace('{{' . $key . '}}', $escaped, $content);
            }
        }

        return $content;
    }

    // handles nested {{#foreach}} correctly by tracking brace depth
    private function expandForeach($content, $data) {
        $result = '';
        $pos    = 0;
        $len    = strlen($content);

        while ($pos < $len) {
            $start = strpos($content, '{{#foreach ', $pos);
            if ($start === false) {
                $result .= substr($content, $pos);
                break;
            }

            $result .= substr($content, $pos, $start - $pos);

            $nameStart = $start + 11;
            $nameEnd   = strpos($content, '}}', $nameStart);
            $varname   = substr($content, $nameStart, $nameEnd - $nameStart);
            $bodyStart = $nameEnd + 2;

            $depth     = 1;
            $searchPos = $bodyStart;
            $closePos  = null;

            while ($searchPos < $len && $depth > 0) {
                $nextOpen  = strpos($content, '{{#foreach ', $searchPos);
                $nextClose = strpos($content, '{{/foreach}}', $searchPos);

                if ($nextClose === false) break;

                if ($nextOpen !== false && $nextOpen < $nextClose) {
                    $depth++;
                    $searchPos = $nextOpen + 11;
                } else {
                    $depth--;
                    if ($depth === 0) {
                        $closePos = $nextClose;
                        $body     = substr($content, $bodyStart, $closePos - $bodyStart);
                        $pos      = $closePos + 12;

                        $items = $data[$varname] ?? [];
                        foreach ($items as $item) {
                            $result .= $this->processTemplate($body, $item);
                        }
                        break;
                    }
                    $searchPos = $nextClose + 12;
                }
            }

            if ($closePos === null) {
                $result .= '{{#foreach ' . $varname . '}}';
                $pos = $bodyStart;
            }
        }

        return $result;
    }
}
