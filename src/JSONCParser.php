<?php

namespace struktal\JSONCParser;

class JSONCParser {
    public function parse(string $jsonc): string {
        $json = "";
        $length = strlen($jsonc);
        $inString = false;

        for($i = 0; $i < $length; $i++) {
            $character = $jsonc[$i];

            if($inString) {
                $json .= $character;

                if($character === "\x5C" && $i + 1 < $length) {
                    $json .= $jsonc[++$i];
                } elseif($character === "\x22") {
                    $inString = false;
                }

                continue;
            }

            if($character === "\x22") {
                $inString = true;
                $json .= $character;
                continue;
            }

            if($character !== "/" || $i + 1 >= $length) {
                $json .= $character;
                continue;
            }

            $nextCharacter = $jsonc[$i + 1];

            if($nextCharacter === "/") {
                $json .= "  ";
                $i++;

                while($i + 1 < $length && $jsonc[$i + 1] !== "\r" && $jsonc[$i + 1] !== "\n") {
                    $json .= " ";
                    $i++;
                }

                continue;
            }

            if($nextCharacter === "*") {
                $json .= "  ";
                $i += 2;
                $closed = false;

                while($i < $length) {
                    if($jsonc[$i] === "*" && $i + 1 < $length && $jsonc[$i + 1] === "/") {
                        $json .= "  ";
                        $i++;
                        $closed = true;
                        break;
                    }

                    $json .= $jsonc[$i] === "\r" || $jsonc[$i] === "\n" ? $jsonc[$i] : " ";
                    $i++;
                }

                if(!$closed) {
                    throw new \JsonException("Unterminated block comment");
                }

                continue;
            }

            $json .= $character;
        }

        if(!json_validate($json)) {
            throw new \JsonException("Invalid JSONC input");
        }

        return $json;
    }
}
