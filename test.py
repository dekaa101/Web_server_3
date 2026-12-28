import sys
import os
import subprocess
import pytest

# Для Windows
INTERPRETER = sys.executable

def run_script(filename, input_data=None):
    proc = subprocess.run(
        [INTERPRETER, filename],
        input='\n'.join(input_data if input_data else []),
        capture_output=True,
        text=True,
        check=False
    )
    return proc.stdout.strip()

test_data = {
    'python_if_else': [
        ('1', 'Weird'),
        ('4', 'Not Weird'),
        ('3', 'Weird'),
        ('6','Weird'),
        ('22', 'Not Weird')
    ],
    'arithmetic_operators': [
        (['1', '2'], ['3', '-1', '2']),
        (['10', '5'], ['15', '5', '50']),
        (['100', '1'], ['101', '99', '100']),
        (['0', '0'], ['0', '0', '0']),
    ],
    'division': [
        (['3', '5'], ['0', '0.6']),
        (['10', '2'], ['5', '5.0']),
        (['9', '3'], ['3', '3.0']),
    ],
    'loops': [
        ('3', ['0', '1', '4']),
        ('1', ['0']),
        ('5', ['0', '1', '4', '9', '16']),
    ],
    'print_function': [
        ('5', '12345'),
        ('1', '1'),
        ('10', '12345678910'),
    ],
    'second_score': [
        (['5', '2 3 6 6 5'], '5'),
        (['2', '10 20'], '10'),
        (['4', '1 1 1 2'], '1'),
    ],
    'anagram': [
        (['listen', 'silent'], 'YES'),
        (['hello', 'world'], 'NO'),
        (['abc', 'abcd'], 'NO'),
        (['abc', 'abc'], 'YES'),
    ],
    'is_leap': [
        ('2000', 'True'),
        ('1900', 'False'),
        ('2024', 'True'),
        ('2023', 'False'),
    ],
    'happiness': [
        (['3 2', '1 5 3', '3 1', '5 7'], '1'),
        (['3 3', '1 2 3', '1 2 3', '4 5 6'], '3'),
        (['3 3', '4 5 6', '1 2 3', '4 5 6'], '-3'),
        (['2 2', '7 8', '1 2', '3 4'], '0'),
    ],
    'metro': [
        (['3', '1 5', '2 3', '6 8', '3'], '2'),
        (['1', '5 10', '5'], '1'),
        (['1', '5 10', '10'], '1'),
        (['2', '1 2', '3 4', '10'], '0'),
    ],
    'minion_game': [
        ('BANANA', 'Стюарт 12'),
        ('A', 'Кевин 1'),
        ('B', 'Стюарт 1'),
    ],
    'swap_case': [
        ('Pythonist 2', 'pYTHONIST 2'),
        ('hello', 'HELLO'),
        ('WORLD', 'world'),
        ('AbC123xYz', 'aBc123XyZ'),
    ],
    'split_and_join': [
        ('this is a string', 'this-is-a-string'),
        ('hello', 'hello'),
        ('a  b   c', 'a-b-c'),
    ],
}

def test_hello_world():
    assert run_script('hello_world.py') == 'Hello, world!'

@pytest.mark.parametrize("input_data, expected", test_data['python_if_else'])
def test_python_if_else(input_data, expected):
    assert run_script('python_if_else.py', [input_data]) == expected

@pytest.mark.parametrize("input_data, expected", test_data['arithmetic_operators'])
def test_arithmetic_operators(input_data, expected):
    assert run_script('arithmetic_operators.py', input_data).split('\n') == expected


# ==================== Ниже добавлены тесты для остальных задач ====================

# ---------- 1) hello.py (название файла по условию задания) ----------

def test_hello_python():
    assert run_script('hello.py') == 'Hello, World!'


# ---------- 4) division.py ----------

@pytest.mark.parametrize("input_data, expected", test_data['division'])
def test_division(input_data, expected):
    assert run_script('division.py', input_data).split('\n') == expected

def test_division_by_zero_does_not_crash():
    out = run_script('division.py', ['5', '0'])
    assert out != ''


# ---------- 5) loops.py ----------

@pytest.mark.parametrize("input_data, expected", test_data['loops'])
def test_loops(input_data, expected):
    assert run_script('loops.py', [input_data]).split('\n') == expected


# ---------- 6) print_function.py ----------

@pytest.mark.parametrize("input_data, expected", test_data['print_function'])
def test_print_function(input_data, expected):
    assert run_script('print_function.py', [input_data]) == expected


# ---------- 7) second_score.py ----------

@pytest.mark.parametrize("input_data, expected", test_data['second_score'])
def test_second_score(input_data, expected):
    assert run_script('second_score.py', input_data) == expected


# ---------- 8) nested_list.py ----------

def test_nested_list_two_winners():
    input_data = ['5', 'Гарри', '37.21', 'Берри', '37.21', 'Тина', '37.2', 'Акрити', '41', 'Харш', '39']
    out = run_script('nested_list.py', input_data)
    assert out.split('\n') == ['Берри', 'Гарри']

def test_nested_list_single_winner():
    input_data = ['3', 'chi', '20.0', 'beta', '50.0', 'alpha', '90.0']
    out = run_script('nested_list.py', input_data)
    assert out == 'beta'

def test_nested_list_example_from_task():
    input_data = ['3', 'chi', '20.0', 'beta', '50.0', 'alpha', '50.0']
    out = run_script('nested_list.py', input_data)
    assert out.split('\n') == ['alpha', 'beta']


# ---------- 9) lists.py ----------

def test_lists_example_from_task():
    input_data = [
        '12', 'insert 0 5', 'insert 1 10', 'insert 0 6', 'print', 'remove 6',
        'append 9', 'append 1', 'sort', 'print', 'pop', 'reverse', 'print'
    ]
    out = run_script('lists.py', input_data)
    assert out.split('\n') == ['[6, 5, 10]', '[1, 5, 9, 10]', '[9, 5, 1]']

def test_lists_insert_and_print():
    input_data = ['4', 'append 1', 'append 2', 'insert 1 3', 'print']
    out = run_script('lists.py', input_data)
    assert out == '[1, 3, 2]'

def test_lists_pop():
    input_data = ['5', 'append 1', 'append 2', 'append 3', 'pop', 'print']
    out = run_script('lists.py', input_data)
    assert out == '[1, 2]'


# ---------- 10) swap_case.py ----------

@pytest.mark.parametrize("input_data, expected", test_data['swap_case'])
def test_swap_case(input_data, expected):
    assert run_script('swap_case.py', [input_data]) == expected


# ---------- 11) split_and_join.py ----------

@pytest.mark.parametrize("input_data, expected", test_data['split_and_join'])
def test_split_and_join(input_data, expected):
    assert run_script('split_and_join.py', [input_data]) == expected


# ---------- 12) max_word.py ----------

def test_max_word_on_attached_file():
    # example.txt приложен к заданию; ожидаемое слово максимальной длины -- "сосредоточенности" (17 букв)
    out = run_script('max_word.py')
    assert out == 'сосредоточенности'

def _run_in_dir(filename, work_dir, input_data=None):
    """Запускает скрипт из основной папки, но с текущей рабочей директорией work_dir
    (чтобы скрипт читал файл example.txt/products.csv именно оттуда)."""
    script_path = os.path.abspath(filename)
    proc = subprocess.run(
        [INTERPRETER, script_path],
        input='\n'.join(input_data if input_data else []),
        capture_output=True,
        text=True,
        check=False,
        cwd=work_dir,
    )
    return proc.stdout.strip()

def test_max_word_single_winner(tmp_path):
    (tmp_path / 'example.txt').write_text('Hi there, extraordinary things happen daily.', encoding='utf-8')
    out = _run_in_dir('max_word.py', tmp_path)
    assert out == 'extraordinary'

def test_max_word_multiple_winners_ignoring_punctuation(tmp_path):
    (tmp_path / 'example.txt').write_text("Hi! cat-dog, fox owl; bee: ant?", encoding='utf-8')
    out = _run_in_dir('max_word.py', tmp_path)
    assert out.split('\n') == ['cat', 'dog', 'fox', 'owl', 'bee', 'ant']


# ---------- 13) price_sum.py ----------

def test_price_sum_on_attached_file():
    # products.csv приложен к заданию; итоговые суммы по категориям Взрослый/Пенсионер/Ребенок
    out = run_script('price_sum.py')
    assert out == '6842.84 5891.06 6810.90'

def test_price_sum_synthetic_file(tmp_path):
    content = (
        "Продукт,Взрослый,Пенсионер,Ребенок\n"
        "хлеб,10.00,8.00,6.00\n"
        "молоко,20.00,15.00,25.00\n"
    )
    (tmp_path / 'products.csv').write_text(content, encoding='utf-8')
    out = _run_in_dir('price_sum.py', tmp_path)
    assert out == '30.00 23.00 31.00'


# ---------- 14) anagram.py ----------

@pytest.mark.parametrize("input_data, expected", test_data['anagram'])
def test_anagram(input_data, expected):
    assert run_script('anagram.py', input_data) == expected


# ---------- 15) metro.py ----------

@pytest.mark.parametrize("input_data, expected", test_data['metro'])
def test_metro(input_data, expected):
    assert run_script('metro.py', input_data) == expected


# ---------- 16) minion_game.py ----------

@pytest.mark.parametrize("input_data, expected", test_data['minion_game'])
def test_minion_game(input_data, expected):
    assert run_script('minion_game.py', [input_data]) == expected


# ---------- 17) is_leap.py ----------

@pytest.mark.parametrize("input_data, expected", test_data['is_leap'])
def test_is_leap(input_data, expected):
    assert run_script('is_leap.py', [input_data]) == expected


# ---------- 18) happiness.py ----------

@pytest.mark.parametrize("input_data, expected", test_data['happiness'])
def test_happiness(input_data, expected):
    assert run_script('happiness.py', input_data) == expected


# ---------- 19) pirate_ship.py ----------

def test_pirate_ship_fractional_item():
    input_data = ['50 3', 'zoloto 10 60', 'serebro 20 100', 'bronza 30 120']
    out = run_script('pirate_ship.py', input_data)
    assert out.split('\n') == ['serebro 20 100', 'bronza 20 80', 'zoloto 10 60']

def test_pirate_ship_exact_capacity():
    input_data = ['30 2', 'sundook 10 100', 'larec 20 150']
    out = run_script('pirate_ship.py', input_data)
    assert out.split('\n') == ['larec 20 150', 'sundook 10 100']

def test_pirate_ship_capacity_exceeds_total_weight():
    input_data = ['100 2', 'moneta 10 50', 'kolco 5 30']
    out = run_script('pirate_ship.py', input_data)
    assert out.split('\n') == ['moneta 10 50', 'kolco 5 30']


# ---------- 20) matrix_mult.py ----------

def test_matrix_mult_2x2():
    input_data = ['2', '1 2', '3 4', '5 6', '7 8']
    out = run_script('matrix_mult.py', input_data)
    assert out.split('\n') == ['19 22', '43 50']

def test_matrix_mult_identity():
    input_data = ['2', '1 0', '0 1', '5 6', '7 8']
    out = run_script('matrix_mult.py', input_data)
    assert out.split('\n') == ['5 6', '7 8']

def test_matrix_mult_3x3_identity():
    input_data = ['3', '1 0 0', '0 1 0', '0 0 1', '1 2 3', '4 5 6', '7 8 9']
    out = run_script('matrix_mult.py', input_data)
    assert out.split('\n') == ['1 2 3', '4 5 6', '7 8 9']

def test_matrix_mult_with_negative_numbers():
    input_data = ['2', '-1 2', '3 -4', '1 0', '0 1']
    out = run_script('matrix_mult.py', input_data)
    assert out.split('\n') == ['-1 2', '3 -4']
