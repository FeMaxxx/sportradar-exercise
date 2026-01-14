# Football World Cup ScoreBoard

## Description

This is a live Football World Cup ScoreBoard implemented in Symfony using clean domain-driven architecture.  
The service supports the following operations:

-   Start a game (`startGame`)
-   Finish a game (`finishGame`)
-   Update the score (`updateScore`)
-   Get a summary of all games (`getSummary`), sorted by:
    1. Total score (descending)
    2. Most recent added if total scores are equal

## Project Structure

-   `Domain/Model` — Game entity
-   `Domain/ValueObject` — Score value object
-   `Domain/Repository` — GameRepositoryInterface
-   `Infrastructure/Repository` — InMemoryGameRepository
-   `Domain/Service` — ScoreBoard service
-   `Tests` — PHPUnit unit tests

## Running Tests

Run all tests with:

```bash
php bin/phpunit
```
