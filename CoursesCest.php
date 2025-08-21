<?php

class CoursesCest
{
    public function _before(AcceptanceTester $I)
    {
        $DashboardBookings_cest  = new DashBoardBookingsCest();
        $DashboardBookings_cest->Login($I);
    }

    // tests
    public function Categories(AcceptanceTester $I)
    {
        $I->amOnUrl('https://learntosail.demo.rewasoft.net/admin/category');
        $I->see('Category Management');
        $I->click('body > div.layout-wrapper.layout-content-navbar > div > div > div > div > div.title-section.d-flex.mt-4.align-items-center.justify-content-between > a');
        $I->see('Category  / Create Category');
        $I->fillField('name','Nike');
        $I->selectOption('parent','1');
        $I->fillField('//*[@id="category_des"]','test');
        $I->attachFile('#featured-image','img.jpg');
        $I->click('#active');
    }
}
