def compute_average_scores(scores):
    return tuple(sum(student) / len(student) for student in zip(*scores))


if __name__ == '__main__':
    _, subject_count = map(int, input().split())
    scores = [tuple(map(float, input().split())) for _ in range(subject_count)]
    for score in compute_average_scores(scores):
        print(f'{score:.1f}')
