# Contributing
When working with this repository the following guidelines must be observed;

### Use the service model architecture
Every controller should have a corresponding service class that performs the necessary actions.

### Use the Single Responsibility Principle (SRP)
Any class, trait, model, etc... should only be responsible of performing one thing.
If you have a situation where a class is used for validation, performing updates and rendering
results, this should be split into 3 separate classes; Validation, Model, Output

### Observe Principle of Least Privilege (POLP)
Controllers should only respond to the HTTP methods necessary<br>
_example: If we have a GET controller it should only accept GET requests and nothing else._

#### Use Form Request
Additionally to POLP principles, every request / endpoint combination should have a unique
form request class that handles that specific method on a specific endpoint
_example: If you have the endpoint `/my-endpoint` and it supports `GET` and `POST` requests,
there should a `GETFormRequest` & `POSTFormRequest` respectively

### Use Consistent API Design
All endpoints of the same type should follow the same structure to ensure the API is predictable<br>
For responses we pass everything via; `App\Http\Responses\ApiResponse`<br>
_For request data there is no defined standard yet_

### Any new code added should be covered by unit / feature tests
1. Unit tests should be written in PEST
2. All unit / feature tests should be passing before merging

<br>

---

## Coding Standards

### Directory & Naming Conventions
- app/Services: `App\Services\{ServiceName}`
- app/Models: `App\Models\{ModelName}`
- app/Providers: `App\Providers\{ProviderName}`
- app/...: `App\...\{Name}`
- tests/Feature: `{NameTest}`
- test/Unit: `{NameTest}`

### PSR Standards
A minimum of PSR2 is required, however, when possible use PSR12

<br>

----

## Commits & Merge Requests
### Commit Message Format
\[TICKET-NUMBER\]: What is being committed

### Merge Requests
\[TICKET-NUMBER\]: Feature summary / Bug being fixes

