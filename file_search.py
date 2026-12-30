import os
import sys
from itertools import islice
from pathlib import Path


def file_search(filename, directory=None, *, keepends=False):
    directory = Path(__file__).resolve().parent if directory is None else Path(directory)
    for root, directories, files in os.walk(directory):
        directories.sort()
        if filename in files:
            with (Path(root) / filename).open(encoding='utf-8') as file:
                text = ''.join(islice(file, 5))
                return text if keepends else text.removesuffix('\n')
    return f'Файл {filename} не найден'


if __name__ == '__main__':
    sys.stdout.write(file_search(sys.argv[1], keepends=True))
