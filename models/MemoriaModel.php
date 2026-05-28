<?php
class MemoriaModel {
    public const NIVELES = [
        'facil'  => ['label'=>'Fácil',  'pares'=>6,  'cols'=>4],
        'medio'  => ['label'=>'Medio',  'pares'=>10, 'cols'=>5],
        'dificil'=> ['label'=>'Difícil','pares'=>18, 'cols'=>6],
    ];

    private const EMOJIS = [
        '🐶','🐱','🐭','🐹','🐰','🦊','🐻','🐼','🐨','🐯',
        '🦁','🐮','🐸','🐵','🐔','🐧','🐦','🦆','🦅','🦉',
        '🌸','🌺','🌻','🌹','🍎','🍊','🍋','🍇','🍓','🍉',
        '⚽','🏀','🎾','🏈','🎯','🎮','🎲','🎸','🎹','🎭',
    ];

    public function generarTablero(string $nivel): array {
        $cfg   = self::NIVELES[$nivel] ?? self::NIVELES['facil'];
        $emojis = array_slice(self::EMOJIS, 0, $cfg['pares']);
        $cartas = array_merge($emojis, $emojis);
        shuffle($cartas);
        return ['cartas' => $cartas, 'cols' => $cfg['cols'], 'pares' => $cfg['pares']];
    }
}
