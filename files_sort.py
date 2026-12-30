import sys
from pathlib import Path


def files_sort(directory):
    files = (entry for entry in Path(directory).iterdir() if entry.is_file())
    return [entry.name for entry in sorted(files, key=lambda entry: (entry.suffix, entry.name))]


if __name__ == '__main__':
    for filename in files_sort(sys.argv[1]):
        print(filename)
