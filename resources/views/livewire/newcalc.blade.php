<?php

use function Livewire\Volt\{state, mount};

state(['value1', 'operator', 'value2', 'result']);

mount(function($value1, $operator, $value2){
    $this->value1 = $value1;
    $this->operator = $this->mathematicate($operator);
    $this->value2 = $value2;
    $this->result = $this->calculate($value1, $operator, $value2);
});

$mathematicate = function($symbol){
    return match($symbol){
        "addition" => "+",
        "subtraction" => "-",
        "multiplication" => "×",
        "division" => "÷",
        default => "?",
    };
};

$calculate = function($value1, $operator, $value2) {
    if ($operator === 'addition') {
        return $value1 + $value2;
    } elseif ($operator === 'subtraction') {
        return $value1 - $value2;
    } elseif ($operator === 'multiplication') {
        return $value1 * $value2;
    } elseif ($operator === 'division') {
        if ($value2 != 0) {
            return $value1 / $value2;
        } else {
            return "解なし";
        }
    } else {
        return "無効な演算子です";
    }
};

$calculate = function($value1, $operator, $value2) {
    if ($operator === 'addition') {
        return $value1 + $value2;
    } elseif ($operator === 'subtraction') {
        return $value1 - $value2;
    } elseif ($operator === 'multiplication') {
        return $value1 * $value2;
    } elseif ($operator === 'division') {
        if ($value2 != 0) {
            return $value1 / $value2;
        } else {
            return "解なし";
        }
    } else {
        return "無効な演算子です";
    }
};

/*デバック
http://localhost/calcs/1/addition/2 のとき、ブラウザに1 + 2 = 3を表示
http://localhost/calcs/3/subtraction/1 のとき、ブラウザに3 - 1 = 2を表示
http://localhost/calcs/2/multiplication/4 のとき、ブラウザに2 × 4 = 8を表示
http://localhost/calcs/4/division/2 のとき、ブラウザに4 ÷ 2 = 2を表示
http://localhost/calcs/2/division/0 のとき、ブラウザに2 ÷ 0 = 解なしを表示
http://localhost/calcs/2/test/4 のとき、ブラウザに2 ? 4 = 無効な演算子ですを表示
*/

?>

<div>
    <h1>計算結果</h1>
    <h2>{{$value1}}{{$operator}}{{$value2}}={{$result}}</h2>
</div>
