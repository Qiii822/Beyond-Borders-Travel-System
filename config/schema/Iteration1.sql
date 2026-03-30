# Copyright (c) COST.Co (Computer Operations Software Technologies Company)
#
# For full copyright and license information, please see (https://costco.com)

CREATE TABLE  users (
    id int AUTO_INCREMENT NOT NULL,
    first_name varchar(255) NOT NULL,
    last_name varchar(255) NOT NULL,
    date_of_birth date NOT NULL,
    gender ENUM('male','female','prefer not to say') NOT NULL,
    email varchar(255) NOT NULL UNIQUE,
    phone_number varchar(20) NOT NULL,
    password varchar(255) NOT NULL,
    created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    roles ENUM('customer', 'admin') NOT NULL,
    PRIMARY KEY (id)
);

