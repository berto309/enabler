# DB Structure

## Connection: Shared

- Admins

  - id 
  - name
  - username
  - email
  - password
  
- Customers

  - id
  - name
  - status
  - email
  - line1
  - line2
  - line3
  - unit_number
  - city
  - state
  - postal_code
  - country
  - agreed_to_terms
  - agreed_to_privacy

  `TODO: Add payment details`

- Lookup
 - id
 - customer_id
 - workspace_id
 - sub
 - domain


- Workspaces

  - id
  - customer_id
  - name
  - sub
  - domain
  - status
  - activation_token
  - activation_at

  BannedSubdomains
  - id
  - sub
  - description
  

## Connection: Workspace

- Members
    -  id                  
    -  email             
    - password
    - name            
    - avatar
    - profile (JSON)
    - remember_token
    - email_token
    - email_verified_at

- Member_Workspace 
    - id
    - user_id
    - workspace_id


- Users
    - id                  
    -  email             
    - password
    - name            
    - avatar
    - profile
    - remember_token
    - email_token
    - email_verified_at
        

Addresses
- id
- workspace_id
- line1
- line2
- line3
- unit_number
- city
- state
- zip

Role
- id
- type
- member
- workspace_id
