from datetime import datetime
from functools import wraps
from pathlib import Path
from time import perf_counter


def function_logger(path):
    def decorate(function):
        @wraps(function)
        def logged(*args, **kwargs):
            arguments = []
            if args:
                arguments.append(repr(args))
            if kwargs:
                arguments.append(repr(kwargs))

            started_at = datetime.now()
            started_counter = perf_counter()
            result = function(*args, **kwargs)
            elapsed = perf_counter() - started_counter
            finished_at = datetime.now()

            lines = [
                function.__name__,
                started_at.strftime('%Y-%m-%d %H:%M:%S'),
                *arguments,
                '-' if result is None else str(result),
                finished_at.strftime('%Y-%m-%d %H:%M:%S'),
                f'{elapsed:.6f}',
            ]
            with Path(path).open('a', encoding='utf-8') as file:
                file.write('\n'.join(lines) + '\n')
            return result

        return logged

    return decorate
