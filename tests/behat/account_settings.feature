@paygw @paygw_payhub @javascript
Feature: Set up Payment hub in a payment account
  In order to take course payments through Payment hub
  As an administrator
  I choose which gateways it offers and at what exchange rates

  Background:
    Given the following "core_payment > payment accounts" exist:
      | name     |
      | Account1 |
    And the following config values are set as admin:
      | paygw_plugins_sortorder | paypal,payhub |
    And I log in as "admin"
    And I navigate to "Payments > Payment accounts" in site administration
    And I click on "Payment hub" "link" in the "Account1" "table_row"

  @accessibility
  Scenario: A rate that cannot be read is refused with an example
    Given the page should meet accessibility standards
    When I set the field "Exchange rates" to "USD EUR about one"
    And I press "Save changes"
    Then I should see "Write one per line, such as USD EUR 0.92."
    And I set the field "Exchange rates" to "USD EUR 0.92"
    And I press "Save changes"
    And I should see "Payment hub" in the "Account1" "table_row"

  Scenario: The hub cannot be enabled without a gateway to offer
    When I set the field "Enable" to "1"
    And I press "Save changes"
    Then I should see "Offer at least one gateway to enable the hub."
