use remindate;

create table if not exists users(
	id UNSIGNED INT PRIMARY KEY AUTO_INCREMENT,
    name varchar(255) NOT NULL;
    email varchar(255) NOT NULL UNIQUE;
    password varchar(255) NOT NULL,
    email_verified_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);