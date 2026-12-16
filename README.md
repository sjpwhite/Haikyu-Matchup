# MatchUp!!

**A full-stack volleyball team builder and match simulator inspired by Haikyu!!**

Version: 1.0.0  
Developer: Stephen J.P. White  
Development period: November – December 2026  
Status: Initial release completed

## Overview

SMALL DISCLAIMER: This README was made by AI, I couldn't be asked to do it myself as I have other projects to start working on.

MatchUp!! is a web-based volleyball simulation application that allows users to create characters, construct their own teams and simulate competitive volleyball matches.

The project was independently developed as a personal learning and portfolio project, with the intention of expanding my understanding of full-stack web development, relational databases, application logic and algorithm design.

Rather than relying on an existing simulation engine or web development framework, MatchUp!! was developed using native PHP, JavaScript and SQL.

## Features

### Character Management
- Browse preset and custom characters.
- Create custom characters with individual attributes.
- View character information, statistics and positions.
- Assign characters to multiple teams.

### Team Management
- Browse preset and custom teams.
- Construct custom volleyball teams.
- Assign players to their respective positions.
- Customise team names, colours and logos.
- Validate team compositions.

### Match Simulation
- Select two teams and simulate a competitive volleyball match.
- Attribute-based, probabilistic simulation mechanics.
- Player selection, court rotation and positional logic.
- Serving, receiving, setting, attacking and blocking mechanics.
- Individual player performance tracking.
- Automatic MVP selection.
- Statistical leaders across multiple performance categories.
- Dynamically generated match results.

### Match History
- Automatic storage of completed matches in MariaDB.
- Retrieval and presentation of previous match results.
- Winning and losing teams, set scores, MVPs and match dates.

### User Accounts
- User registration and authentication.
- PHP session management.
- User-associated characters and teams.
- Server-side input validation and authorisation.
- Password hashing and prepared database statements.

## Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Website structure |
| CSS3 | Layout, styling and interface design |
| JavaScript | Client-side logic and DOM manipulation |
| PHP | Server-side logic and simulation engine |
| SQL | Database queries and relational data management |
| MariaDB | Database management |
| PDO | PHP database integration |
| Fetch API | Asynchronous client-server communication |
| JSON | Structured data exchange |
| Git | Version control |

## Simulation Engine

The simulation engine is one of the central components of MatchUp!!.

Matches are determined through a combination of individual player attributes, probability calculations, positional selection and volleyball-specific rules.

The engine tracks individual actions throughout each match, including:

- Service aces
- Successful receives
- Assists
- Spike points
- Kill blocks
- Action attempts and errors
- Overall performance grades

Upon completion, the engine generates structured match results containing the winning team, individual set scores, player performances, MVP and statistical leaders.

These results are transmitted to the frontend through an HTTP response in JSON format.

## Application Architecture

MatchUp!! uses a client-server architecture consisting of three primary layers:

- **Frontend:** HTML, CSS and JavaScript handle the interface, user interaction and dynamic presentation of information.
- **Backend:** PHP handles request processing, validation, authentication, database operations and match simulation.
- **Database:** MariaDB stores users, characters, teams, team compositions and match records.

Communication between the frontend and backend is handled through conventional HTTP requests and asynchronous JavaScript requests.

## Learning Objectives

This project was developed to establish and strengthen practical knowledge of:

- Full-stack web development
- Relational database design
- SQL joins, aggregation and constraints
- PHP database integration through PDO
- HTTP requests and responses
- Asynchronous JavaScript
- Authentication and session management
- Server-side validation and access control
- Algorithm and probability-based simulation design
- Debugging and problem-solving
- Modular code organisation

MatchUp!! represents the practical application of these subjects within a single interconnected web application.

## Local Development

The application was developed and tested in a Linux environment.

### Requirements

- PHP
- MariaDB
- PHP PDO with MySQL driver support
- A modern web browser

The PHP development server can be started from the project root using:

`php -S 127.0.0.1:8000`

The application can subsequently be accessed at:

`http://127.0.0.1:8000`

A configured MariaDB database and valid database connection credentials are required.

**Note:** A complete database export and automated installation procedure are not currently included in this release.

## Project Status

Version 1.0.0 represents the conclusion of the project's initial development phase.

The primary objectives of character creation, team building, match simulation and match history have been implemented.

Potential future improvements include:

- Expanded historical match information
- Persistent individual player performance records
- Further simulation balancing
- Improved error handling
- Responsive interface improvements
- Additional documentation and installation support

As a personal learning project, MatchUp!! is not intended to represent production-ready commercial software.

## Disclaimer

MatchUp!! is an unofficial, non-commercial fan project inspired by Haikyu!!

Haikyu!! characters, names and associated copyrighted material belong to their respective rights holders. This project is not affiliated with or endorsed by the official franchise.

## Author

**Stephen J.P. White**

Independent developer and technology student.

- GitHub: https://github.com/sjpwhite/
- LinkedIn: https://www.linkedin.com/in/sjpwhite/

Developed as a personal learning project and demonstration of practical web development capabilities.
