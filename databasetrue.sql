DROP TABLE IF EXISTS nurse_ward;
DROP TABLE IF EXISTS nurse;
DROP TABLE IF EXISTS ward;

CREATE TABLE nurse (
    id_nurse INTEGER PRIMARY KEY,
    name TEXT NOT NULL,
    date TEXT NOT NULL,
    department TEXT NOT NULL,
    shift TEXT NOT NULL
);

CREATE TABLE ward (
    id_ward INTEGER PRIMARY KEY,
    name TEXT NOT NULL
);

CREATE TABLE nurse_ward (
    fid_nurse INTEGER NOT NULL,
    fid_ward INTEGER NOT NULL,
    FOREIGN KEY (fid_nurse) REFERENCES nurse(id_nurse),
    FOREIGN KEY (fid_ward) REFERENCES ward(id_ward)
);

INSERT INTO nurse (id_nurse, name, date, department, shift) VALUES
(1, 'ivanova', '2021-12-20', 'Хірургія', 'Перша'),
(2, 'petrova', '2022-12-20', 'Терапія', 'Друга'),
(3, 'sidorova', '2023-12-20', 'Кардіологія', 'Третя'),
(4, 'egorova', '2024-12-20', 'Неврологія', 'Друга'),
(5, 'Trump', '2026-06-21', 'Кардіологія', 'Третя'),
(6, 'Fox', '2026-06-21', 'Хірургія', 'Друга');

INSERT INTO ward (id_ward, name) VALUES
(1, 'Палата 101'),
(2, 'Палата 102'),
(3, 'Палата 103');

INSERT INTO nurse_ward (fid_nurse, fid_ward) VALUES
(1, 1),
(4, 1),
(4, 2),
(3, 2),
(3, 3),
(2, 1),
(6, 2),
(5, 3);