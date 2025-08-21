<?php
use Codeception\Util\Locator;

class DashboardBookingsCest
{
    public function Login(AcceptanceTester $I)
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
    public function BookingsDiscountcodes(AcceptanceTester $I)
    {
        $I->amOnUrl('https://learntosail.demo.rewasoft.net/admin/discount-codes');
        $I->see('Discount Management');
        $I->click('.btn.btn-primary.text-uppercase.ml-auto.text-14.me-4');
        $I->see('Discounts  / Create Discount');
        $I->fillField('discount_code','DSC200');
        $I->fillField('discount_amount','200');
        $I->fillField('max_use','5');
     //   $I->click('.btn.btn-primary.text-uppercase');
        $I->click('//*[@id="create-form"]/div[2]/button[1]');   //clear  button


    }

    public function Bookings(AcceptanceTester $I)
    
    {
        $I->amOnUrl('https://learntosail.demo.rewasoft.net/admin/booking');
        $I->see('Booking Management');
       // $I->see('Quinn Barlow', Locator::combine(''));
      //  Locator::contains('Search', 'Quinn Barlow'); // label containing name
        $I->fillField('body > div.layout-wrapper.layout-content-navbar > div > div > div > div > div.card.px-3.pt-4.mt-4.pb-0 > form > div > div:nth-child(2) > input','2023-03-31');
        $I->fillField('filter_name','Hello Test');
      // $I->click('.btn.btn-primary.text-14.w-100');
         $I->click('body > div.layout-wrapper.layout-content-navbar > div > div > div > div > div.card.px-3.pt-4.mt-4.pb-0 > form > div > div.col-xl-3.col-lg-4.mb-4 > div > div.flex-1.pr-2.ms-3 > a');
        

    }
    public function WaitingList(AcceptanceTester $I){
        $I->amOnUrl('https://learntosail.demo.rewasoft.net/admin/waiting');
        $I->see('Waiting List Management');
        $I->fillField('body > div.layout-wrapper.layout-content-navbar > div > div > div > div > div.card.px-3.pt-4.mt-4.pb-0 > form > div > div.col-xl-5.col-lg-4.col-md-6.mb-4 > input','Quinn Barlow');   //search filed
        $I->fillField('body > div.layout-wrapper.layout-content-navbar > div > div > div > div > div.card.px-3.pt-4.mt-4.pb-0 > form > div > div:nth-child(2) > input','2023-03-31');      //search by date
        $I->fillField('body > div.layout-wrapper.layout-content-navbar > div > div > div > div > div.card.px-3.pt-4.mt-4.pb-0 > form > div > div:nth-child(3) > input','ajay shob');       //search by name
        $I->click('body > div.layout-wrapper.layout-content-navbar > div > div > div > div > div.card.px-3.pt-4.mt-4.pb-0 > form > div > div.col-xl-3.col-lg-4.mb-4 > div > div.flex-1.pl-2.ms-3 > button');   //click
        $I->click('.btn.btn-primary.text-14.w-100');   //reset
        $I->amOnPage('/admin/waiting');
         $I->see('Mar 23, 2023 - Mar 24, 2023');
            $I->click('.bx.bx-show');    //view button 
            $I->click('.bx.bx-edit-alt');  //edit button
            $I->click('.bx.bx-trash');
    //    $I->see('Delete Waiting list entry');
    //    $I->click('.btn.btn-primary.text-uppercase.text-14');
        //$I->see('626723');
       // $I->click('');
    //    $register_cest  = new RegisterCest();
    //    $register_cest->Register($I);


    }
    

}
