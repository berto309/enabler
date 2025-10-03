## Workflow

## Terms
- Workspace: refers to a website created by a customer  using the application system.
- System owner: refers to the owner of the application system.
- Verified: Status the customer account has been verified by the rightful customer.

## Pricing
- Since the system follows a **SAAS** subscription model, Customers will have to subscribe their workspace on a monthly/yearly basis based on the pricing plan they select.


## Registration & Onboarding

The customer selects a plan and then proceeds to fill a wizard form with 2 sections i.e. personal info, business info. The customer pays for the plan which the first/new workspace will be subscribed to complete the registration process. The first/new workspace a customer creates will be on a trial mode (optional) for ***2 weeks***. 

Subsequents workspaces created by the same customer will not be on trial mode (if trial mode is enabled) because the customer is already familiar with how the system works.

The following occurs after a customer makes payment to subscribe the first/new workspace to a plan (monthly or yearly):
- Customer personal and business info are stored in the system.

- The customer's workspace is created including db migrations and seeding, storage setup etc to ensure that the workspace is ready to be used. 

A first/new workspace created by the customer will trigger emails to be sent to the customer and the system owner.

- The system owner will receive a **New Customer Registered** email indicating the the name of the customer and workspace created. 

- The customer will receive a **Welcome Email** congratulating the customer for joining the company and also notifying the customer about a workspace being created using their email. The customer will be asked to verify his email via a link to ensure that the customer is the right person who created the workspace for the workspace to be ***verified*** . **Onboarding the customer** is dependent on customer email verification. This link will be valid to be used for 24 hours before it expires. When the customer fails to verify the workspace with this period, they will have to resend the link to their mailbox again to complete the workspace verification process before proceeding with the onboarding. Subsequent workspaces created by the customer will not require the customer to verify their email because they have already verified their email.


## Enabler Authentication & Access
Customers and their workspace members will use a single authentication service (Enabler SSO) to login to workspaces they have access to. Logged in member of a workspace can **switch** to another workspace of the choice provided they have access to that workspace without performing the authentication process since the session will be alive until the user/member logs out of a workspace. This also comes with forgot password functionality. For registration, refer to **Registration & Onboarding**.








