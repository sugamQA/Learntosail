<?php

class LoginCest
{
    public function LoginWithValid(AcceptanceTester $I)
    {
        $I->amOnUrl('https://learntosail.demo.rewasoft.net/login');
        $I->see('Learn2sail');
        $I->fillField('email','rewasoft@gmail.com');
        $I->fillField('password','123456789');
        $I->click('.form-check-input');
        $I->wantTo("Expect user to Login To the Website");
        $I->click('.btn.btn-primary');

    }

    // tests
    public function LoginWithInvalid (AcceptanceTester $I)
    {
        $I->amOnUrl('https://learntosail.demo.rewasoft.net/login');
        $I->see('Learn2sail');
        $I->fillField('email','rewasoft@gmail.com');
        $I->fillField('password','12345679');
        $I->click('.form-check-input');
        $I->click('.btn.btn-primary');
        $I->see('These credentials do not match our records.');
    }
}
