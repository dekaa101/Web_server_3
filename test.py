import math
import random
import shutil
import subprocess
import sys
from datetime import datetime
from pathlib import Path

import pytest

from average_scores import compute_average_scores
from circle_square_mk import circle_square_mk
from complex_numbers import Complex
from email_validation import filter_mail, fun
from fact import fact_it, fact_rec
from fibonacci import cube, fibonacci
from file_search import file_search
from files_sort import files_sort
from log_decorator import function_logger
from my_sum import my_sum
from my_sum_argv import sum_from_args
from people_sort import name_format
from phone_number import sort_phone
from plane_angle import Point, plane_angle
from process_list import process_list, process_list_gen
from show_employee import show_employee
from sum_and_sub import sum_and_sub

ROOT = Path(__file__).resolve().parent


def run_script(script, args=(), stdin='', cwd=None):
    result = subprocess.run(
        [sys.executable, '-X', 'utf8', str(script), *args],
        input=stdin,
        cwd=cwd,
        capture_output=True,
        encoding='utf-8',
        check=True,
        timeout=10,
    )
    return result.stdout


@pytest.mark.parametrize('factorial', [fact_rec, fact_it])
@pytest.mark.parametrize(('n', 'expected'), [(1, 1), (2, 2), (5, 120), (10, 3628800)])
def test_factorial(factorial, n, expected):
    assert factorial(n) == expected


def test_factorial_large_input_avoids_recursion_limit():
    assert fact_rec(2000) == fact_it(2000)


def test_factorial_upper_bound():
    assert fact_rec(100000).bit_length() == int(math.lgamma(100001) / math.log(2)) + 1


@pytest.mark.parametrize(('args', 'expected'), [
    (('Иванов Иван Иванович', 30000), 'Иванов Иван Иванович: 30000 ₽'),
    (('Мария',), 'Мария: 100000 ₽'),
    (('Анна', 0), 'Анна: 0 ₽'),
])
def test_employee(args, expected):
    assert show_employee(*args) == expected


@pytest.mark.parametrize(('a', 'b', 'expected'), [
    (8, 3, (11, 5)), (3, 8, (11, -5)), (0, 0, (0, 0)), (-2.5, 0.5, (-2, -3)),
])
def test_sum_and_difference(a, b, expected):
    assert sum_and_sub(a, b) == expected


@pytest.mark.parametrize('processor', [process_list, lambda data: list(process_list_gen(data))])
@pytest.mark.parametrize(('data', 'expected'), [
    ([2], [4]), ([3], [27]), ([0, -2, -3], [0, 4, -27]), ([2, 5, 2], [4, 125, 4]),
])
def test_process_list(processor, data, expected):
    assert processor(data) == expected


def test_generator_is_lazy():
    data = iter([2, 3])
    results = process_list_gen(data)
    assert next(results) == 4
    assert next(data) == 3


@pytest.mark.parametrize(('values', 'expected'), [
    ((), 0), ((7,), 7), ((1, 2, 3), 6), ((-1.5, 2, -0.5), 0),
])
def test_my_sum(values, expected):
    assert my_sum(*values) == expected


@pytest.mark.parametrize(('args', 'expected'), [
    ([], 0), (['1', '2', '3', '4', '5'], 15), (['-3', '2.5'], -0.5),
    (['1e2', '0.5'], 100.5),
])
def test_sum_from_args(args, expected):
    assert sum_from_args(args) == expected


def test_files_grouped_by_extension(tmp_path):
    for name in ('b.txt', 'a.py', 'b.py', 'a.txt', 'README'):
        (tmp_path / name).touch()
    (tmp_path / 'excluded.py').mkdir()
    assert files_sort(tmp_path) == ['README', 'a.py', 'b.py', 'a.txt', 'b.txt']


def test_files_sort_empty_directory(tmp_path):
    assert files_sort(tmp_path) == []


def test_files_sort_cli_no_files(tmp_path):
    (tmp_path / 'not_a_file.txt').mkdir()
    assert run_script(ROOT / 'files_sort.py', [tmp_path]) == ''


def test_files_sort_cli_example(tmp_path):
    for name in ('c.py', 'b.txt', 'a.py', 'b.py', 'a.txt', 'c.txt'):
        (tmp_path / name).touch()
    assert run_script(ROOT / 'files_sort.py', [tmp_path]).splitlines() == [
        'a.py', 'b.py', 'c.py', 'a.txt', 'b.txt', 'c.txt',
    ]


@pytest.mark.parametrize('lines', [[], ['one'], ['1', '2', '3', '4', '5', '6']])
def test_recursive_file_search(tmp_path, lines):
    subdirectory = tmp_path / 'one' / 'two'
    subdirectory.mkdir(parents=True)
    (subdirectory / 'example.txt').write_text('\n'.join(lines), encoding='utf-8')
    assert file_search('example.txt', tmp_path) == '\n'.join(lines[:5])


def test_file_search_missing(tmp_path):
    assert file_search('absent.txt', tmp_path) == 'Файл absent.txt не найден'


@pytest.mark.parametrize(('content', 'expected'), [
    ('', ''), ('\n', '\n'), ('без переноса', 'без переноса'),
    ('1\n\n3\n4\n5\n6\n', '1\n\n3\n4\n5\n'),
])
def test_file_search_cli_from_different_directory(tmp_path, content, expected):
    script = tmp_path / 'project' / 'file_search.py'
    nested = script.parent / 'subdir' / 'inner'
    nested.mkdir(parents=True)
    shutil.copyfile(ROOT / script.name, script)
    (tmp_path / 'example.txt').write_text('wrong directory', encoding='utf-8')
    (nested / 'example.txt').write_text(content, encoding='utf-8')
    assert run_script(script, ['example.txt'], cwd=tmp_path) == expected


@pytest.mark.parametrize(('email', 'valid'), [
    ('lara@mospolytech.ru', True), ('brian-23@host9.com', True), ('a_B@C.d', True),
    ('a.b@site.ru', False), ('a@sub.site.ru', False), ('a@my-site.ru', False),
    ('a@site.info', False), ('a@site.r2', False), ('@site.ru', False),
    ('a@.ru', False), ('a@site.', False), ('а@site.ru', False), ('a@site.ru ', False),
])
def test_email_validation(email, valid):
    assert fun(email) is valid


def test_filter_mail_ignores_invalid_addresses():
    assert filter_mail(['z@site.io', 'broken', 'a@site.io']) == ['z@site.io', 'a@site.io']


@pytest.mark.parametrize(('count', 'expected'), [
    (1, [0]), (2, [0, 1]), (5, [0, 1, 1, 2, 3]),
    (15, [0, 1, 1, 2, 3, 5, 8, 13, 21, 34, 55, 89, 144, 233, 377]),
])
def test_fibonacci(count, expected):
    assert fibonacci(count) == expected


@pytest.mark.parametrize(('value', 'expected'), [(0, 0), (3, 27), (-2, -8)])
def test_cube(value, expected):
    assert cube(value) == expected


@pytest.mark.parametrize(('scores', 'expected'), [
    ([(0, 100, 50)], (0, 100, 50)),
    ([(75,), (80,)], (77.5,)),
    ([(89, 90, 78), (90, 91, 85), (91, 92, 83)], (90, 91, 82)),
])
def test_average_scores(scores, expected):
    assert compute_average_scores(scores) == expected


def test_average_scores_maximum_size():
    scores = [tuple(range(100)) for _ in range(100)]
    assert compute_average_scores(scores) == tuple(range(100))


@pytest.mark.parametrize(('coordinate', 'expected'), [
    ((1, 1, 0), 0), ((1, -1, 0), 180), ((1, 0, 1), 90), ((1, 1, 1), 45),
])
def test_plane_angles(coordinate, expected):
    points = [Point(0, 1, 0), Point(0, 0, 0), Point(1, 0, 0), Point(*coordinate)]
    assert plane_angle(*points) == pytest.approx(expected)


def test_degenerate_plane():
    with pytest.raises(ValueError):
        plane_angle(Point(0, 0, 0), Point(0, 0, 0), Point(1, 0, 0), Point(0, 1, 1))


@pytest.mark.parametrize(('direction', 'expected'), [(1, 0), (-1, 180)])
def test_coplanar_points_on_tilted_plane(direction, expected):
    angle = plane_angle(Point(0, 1, 1), Point(0, 0, 0),
                        Point(1, 0, 0), Point(1, direction, direction))
    assert angle == pytest.approx(expected, abs=1e-10)


@pytest.mark.parametrize('prefix', ['', '0', '8', '+7'])
def test_phone_formats(prefix):
    assert sort_phone([prefix + '0123456789']) == ['+7 (012) 345-67-89']


def test_phones_sorted_by_local_number():
    assert sort_phone(['07895462130', '89875641230', '9195969878']) == [
        '+7 (789) 546-21-30', '+7 (919) 596-98-78', '+7 (987) 564-12-30',
    ]


def test_people_sorted_by_numeric_age():
    assert name_format([['Mike', 'Thomson', '20', 'M'], ['Ann', 'Doe', '9', 'F']]) == [
        'Ms. Ann Doe', 'Mr. Mike Thomson',
    ]


def test_equal_ages_preserve_input_order():
    people = [['Zoe', 'Doe', '20', 'F'], ['Ada', 'Doe', '20', 'F']]
    assert name_format(people) == ['Ms. Zoe Doe', 'Ms. Ada Doe']


@pytest.mark.parametrize(('operation', 'expected'), [
    ('__add__', '7.00+7.00i'), ('__sub__', '-3.00-5.00i'),
    ('__mul__', '4.00+17.00i'), ('__truediv__', '0.26-0.11i'),
])
def test_complex_operations(operation, expected):
    assert str(getattr(Complex(2, 1), operation)(Complex(5, 6))) == expected


@pytest.mark.parametrize(('real', 'imaginary', 'expected'), [
    (4, 0, '4.00+0.00i'), (0, -2, '0.00-2.00i'), (0, 2, '0.00+2.00i'),
])
def test_complex_string(real, imaginary, expected):
    assert str(Complex(real, imaginary)) == expected


def test_complex_modulus_and_zero_division():
    assert str(Complex(3, -4).mod()) == '5.00+0.00i'
    with pytest.raises(ZeroDivisionError):
        Complex(1, 2) / Complex(0, 0)


def test_complex_zero_has_no_negative_sign():
    assert str(Complex(0, 0) / Complex(-1, 0)) == '0.00+0.00i'
    assert str(Complex(-0.0, -0.0)) == '0.00+0.00i'


@pytest.mark.parametrize('radius', [0, 1, 3.5])
def test_monte_carlo_matches_circle_area(monkeypatch, radius):
    monkeypatch.setattr(random, 'random', random.Random(42).random)
    assert circle_square_mk(radius, 10000) == pytest.approx(math.pi * radius ** 2, rel=0.02)


def test_logger_appends_and_records_arguments(tmp_path):
    log = tmp_path / 'test.log'

    @function_logger(log)
    def greeting(name, *, ending='!'):
        return f'Hello, {name}{ending}'

    assert greeting('John', ending='.') == 'Hello, John.'
    assert greeting('Jane') == 'Hello, Jane!'
    lines = log.read_text(encoding='utf-8').splitlines()
    assert lines.count('greeting') == 2
    assert "('John',)" in lines and "{'ending': '.'}" in lines
    assert 'Hello, John.' in lines and 'Hello, Jane!' in lines
    assert float(lines[-1]) >= 0


def test_logger_records_missing_result(tmp_path):
    log = tmp_path / 'test.log'

    @function_logger(log)
    def noop():
        return None

    assert noop() is None
    assert log.read_text(encoding='utf-8').splitlines()[2] == '-'


def test_logger_records_arguments_before_mutation(tmp_path):
    log = tmp_path / 'changes.log'

    @function_logger(log)
    def clear(items, *, options):
        items.clear()
        options.clear()
        return 0

    assert clear([1, 2], options={'debug': True}) == 0
    lines = log.read_text(encoding='utf-8').splitlines()
    assert lines[2:5] == ['([1, 2],)', "{'options': {'debug': True}}", '0']
    for timestamp in (lines[1], lines[5]):
        datetime.strptime(timestamp, '%Y-%m-%d %H:%M:%S')


@pytest.mark.parametrize(('filename', 'args', 'stdin', 'expected'), [
    ('my_sum_argv.py', ['1', '2', '3', '4', '5'], '', '15'),
    ('fibonacci.py', [], '5\n', '[0, 1, 1, 8, 27]'),
    ('email_validation.py', [], '3\nz@site.io\nwrong\na@site.io\n',
     "['a@site.io', 'z@site.io']"),
    ('average_scores.py', [], '2 3\n10 20\n18 28\n14 24\n', '14.0\n24.0'),
    ('average_scores.py', [], '5 3\n89 90 78 93 80\n90 91 85 88 86\n91 92 83 89 90.5\n',
     '90.0\n91.0\n82.0\n90.0\n85.5'),
    ('phone_number.py', [], '2\n89875641230\n9195969878\n',
     '+7 (919) 596-98-78\n+7 (987) 564-12-30'),
    ('people_sort.py', [], '2\nMike Thomson 20 M\nAnn Doe 9 F\n',
     'Ms. Ann Doe\nMr. Mike Thomson'),
    ('complex_numbers.py', [], '2 1\n5 6\n',
     '7.00+7.00i\n-3.00-5.00i\n4.00+17.00i\n0.26-0.11i\n2.24+0.00i\n7.81+0.00i'),
])
def test_command_line_examples(filename, args, stdin, expected):
    assert run_script(ROOT / filename, args, stdin).rstrip('\n') == expected
