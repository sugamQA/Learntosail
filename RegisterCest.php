<?php

class RegisterCest
{
    public function Register(AcceptanceTester $I)
    {
        $I->amOnUrl('https://learntosail.demo.rewasoft.net/register');
        $I->see('Register');
        $I->fillField('first_name','ajay');
        $I->fillField('last_name','shob');
        $I->fillField('email','ajay@gmail.com');
        $I->fillField('phone','93847444');
        $I->fillField('password','123456789');
        $I->fillField('//*[@id="password-confirm"]','123456789');
        $I->click('.btn.btn-primary');

    }

    // tests
    public function tryToTest(AcceptanceTester $I)
    {
    }
}
