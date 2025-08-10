CREATE TABLE plan(
    PlanId int PRIMARY KEY AUTO_INCREMENT,
    UserId int,
    Weight float,
    Height float,
    FitnessGoal varchar(200),
    BpLevel varchar(50),
    HeartRate varchar(50),
    FOREIGN KEY (UserId) REFERENCES users(Id)
);