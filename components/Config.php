<?php

namespace app\components;

class Config {
    
    /* Backend Automated Files Confguration */ 
    const MANUAL_ACTIVATION_CHECKFROMLAST = 10; // Check from last 10 Minutes in seconds
    const MANUAL_ACTIVATION_ENDDURATION_ON = 120; // Run for 120 Minutes(2 hours) from current time
   // const MANUAL_ACTIVATION_ENDDURATION_OFF = 10; // Run for 10 Minutes from current time 
    
    const COMMUNICATION_FAILURE_SINCE = 10; //  Check last 10 Minutes from current time 
    const COMMUNICATION_FAILURE_NOOFTIME_RETRY = 3; //  How many times to send  
    
    /* Backend Automated Files Confguration  Ends*/ 

}
