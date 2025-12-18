<?php

namespace lab9;

use lab9\PasswordValidator;
use PHPUnit\Framework\TestCase;

class PasswordValidatorTest extends TestCase
{
    public function testValidPassword() {
        $this->assertTrue(PasswordValidator::validate('L2q87bi1'));
    }
    public function testNotValidPassword(){
        $this->assertFalse(PasswordValidator::validate('qwerty'));
    }
    public function testPasswordNot8Char() {
        $this->assertFalse(PasswordValidator::validate('seven77')); 
    }
    public function testPasswordNotUppercase(){
        $this->assertFalse(PasswordValidator::validate('qwerty88'));
    }
    public function testPasswordNotDigit(){
        $this->assertFalse(PasswordValidator::validate('qwertyui'));
    }
    public function testPasswordHaveSpace(){
        $this->assertFalse(PasswordValidator::validate('q w e r t y 8 8'));
    }

}
