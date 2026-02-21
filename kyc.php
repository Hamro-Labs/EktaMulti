<?php
require 'functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KYC Form - EKTA Cooperative</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/kyc.css">
</head>
<body>
    <div class="kyc-container">
        <h1 class="form-title">KYC Form - EKTA Multipurpose Co-Operative Ltd.</h1>

        <form id="kycForm" method="POST" action="submit-kyc.php" enctype="multipart/form-data">
            <input type="hidden" name="_token" value="OVdq9nXyO0ELXo9or22i5OR4B8G1r8FMUxVlSnZh">
            <div class="col-12 mb-3">
                <label for="citizenNumber" class="form-label">Name</label>
                <input type="text" class="form-control" name="name" placeholder="Enter Your Name" required>
            </div>
            <div class="card mb-4">
                <div class="card-header">Personal Information</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="dob" class="form-label">Date of Birth:</label>
                            <input type="date" class="form-control" id="dob" name="dob" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="citizenNumber" class="form-label">Citizen Number:</label>
                            <input type="text" class="form-control" id="citizenNumber" name="citizen_number" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="issuedDate" class="form-label">Issued Date:</label>
                            <input type="date" class="form-control" id="issuedDate" name="issued_date" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="religion" class="form-label">Religion:</label>
                            <input type="text" class="form-control" id="religion" name="religion">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="education" class="form-label">Education:</label>
                            <input type="text" class="form-control" id="education" name="education">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="officeNo" class="form-label">Office No:</label>
                            <input type="text" class="form-control" id="officeNo" name="office_no">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="residentPhone" class="form-label">Resident Phone No:</label>
                            <input type="tel" class="form-control" id="residentPhone" name="resident_phone">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="mobile" class="form-label">Mobile:</label>
                            <input type="tel" class="form-control" id="mobile" name="mobile" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="email" class="form-label">Email:</label>
                            <input type="email" class="form-control" id="email" name="email">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="gender" class="form-label">Gender:</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="gender" id="male" value="male" required>
                                <label class="form-check-label" for="male">Male</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="gender" id="female" value="female">
                                <label class="form-check-label" for="female">Female</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header">Permanent Address</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="houseNo" class="form-label">House No:</label>
                            <input type="text" class="form-control" id="houseNo" name="house_no" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="tole" class="form-label">Tole:</label>
                            <input type="text" class="form-control" id="tole" name="tole" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="wardNo" class="form-label">Ward No:</label>
                            <input type="text" class="form-control" id="wardNo" name="ward_no" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="ruralMunicipality" class="form-label">Rural Municipality:</label>
                            <input type="text" class="form-control" id="ruralMunicipality" name="municipality" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="district" class="form-label">District:</label>
                            <input type="text" class="form-control" id="district" name="district" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="province" class="form-label">Province:</label>
                            <input type="text" class="form-control" id="province" name="province" required>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header">Temporary Address</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="tempHouseNo" class="form-label">House No/Block:</label>
                            <input type="text" class="form-control" id="tempHouseNo" name="temp_house_no">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="tempTole" class="form-label">Tole:</label>
                            <input type="text" class="form-control" id="tempTole" name="temp_tole">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="tempWardNo" class="form-label">Ward No:</label>
                            <input type="text" class="form-control" id="tempWardNo" name="temp_ward_no">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="tempRuralMunicipality" class="form-label">Rural
                                Municipality/Municipality:</label>
                            <input type="text" class="form-control" id="temp_municipality" name="tempRuralMunicipality">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="tempDistrict" class="form-label">District:</label>
                            <input type="text" class="form-control" id="tempDistrict" name="temp_district">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="tempProvince" class="form-label">Province:</label>
                            <input type="text" class="form-control" id="tempProvince" name="temp_province">
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header">Contact Address</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="contactHouseNo" class="form-label">House No/Block:</label>
                            <input type="text" class="form-control" id="contactHouseNo" name="contact_house_no">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="contactTole" class="form-label">Tole:</label>
                            <input type="text" class="form-control" id="contactTole" name="contact_tole">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="contactWardNo" class="form-label">Ward No:</label>
                            <input type="text" class="form-control" id="contactWardNo" name="contact_ward_no">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="contactRuralMunicipality" class="form-label">Rural
                                Municipality/Municipality:</label>
                            <input type="text" class="form-control" id="contactRuralMunicipality" name="contact_rural_municipality">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="contactDistrict" class="form-label">District:</label>
                            <input type="text" class="form-control" id="contactDistrict" name="contact_district">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="contactProvince" class="form-label">Province:</label>
                            <input type="text" class="form-control" id="contactProvince" name="contact_province">
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header">Extra Information</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="residentType" class="form-label">Resident Type:</label>
                            <select class="form-control" id="residentType" name="resident_type">
                                <option value="">Select</option>
                                <option value="permanent">Permanent</option>
                                <option value="temporary">Temporary</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="votersIdNo" class="form-label">Voters ID No:</label>
                            <input type="text" class="form-control" id="votersIdNo" name="voters_id_no">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="pollingCenter" class="form-label">Polling Center:</label>
                            <input type="text" class="form-control" id="pollingCenter" name="polling_center">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="passportNo" class="form-label">Passport No:</label>
                            <input type="text" class="form-control" id="passportNo" name="passport_no">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="panNo" class="form-label">PAN No:</label>
                            <input type="text" class="form-control" id="pan_no" name="pan_no">
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header">Family Details</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="grandfatherName" class="form-label">Grandfather's Name:</label>
                            <input type="text" class="form-control" id="grandfatherName" name="grandfather_name">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="fatherName" class="form-label">Father's Name:</label>
                            <input type="text" class="form-control" id="fatherName" name="father_name" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="motherName" class="form-label">Mother's Name:</label>
                            <input type="text" class="form-control" id="motherName" name="mother_name" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="spouseName" class="form-label">Spouse's Name:</label>
                            <input type="text" class="form-control" id="spouseName" name="spouse_name">
                        </div>
                        <div class="col-md-8 mb-3">
                            <label for="maritalStatus" class="form-label">Marital Status:</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="marital_status" id="married" value="Married" required>
                                <label class="form-check-label" for="married">Married</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="marital_status" id="unmarried" value="Unmarried">
                                <label class="form-check-label" for="unmarried">Unmarried</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="marital_status" id="divorced" value="Divorced">
                                <label class="form-check-label" for="divorced">Divorced/Others</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header">Additional Details</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="familyType" class="form-label">Family Type:</label>
                            <select name="family_type_status" id="familyType" class="form-control" required>
                                <option value="Join and Single Kitchen">Join and Single Kitchen</option>
                                <option value="Join but Separate Kitchen">Join but Separate Kitchen</option>
                                <option value="Nuclear Family">Nuclear Family</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="name1" class="form-label">Name</label>
                            <input type="text" class="form-control" id="family_name1" name="family_name1">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="phone1" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="family_phone1" name="family_phone1">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="age1" class="form-label">Age </label>
                            <input type="number" class="form-control" id="family_age1" name="family_age1">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="dob1" class="form-label">Date of Birth</label>
                            <input type="date" class="form-control" id="family_dob1" name="family_dob1">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <input type="text" class="form-control" id="name2" name="family_name2">
                        </div>
                        <div class="col-md-3 mb-3">
                            <input type="text" class="form-control" id="phone2" name="family_phone2">
                        </div>
                        <div class="col-md-3 mb-3">
                            <input type="text" class="form-control" id="age2" name="family_age2">
                        </div>
                        <div class="col-md-3 mb-3">
                            <input type="date" class="form-control" id="dob2" name="family_dob2">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <input type="text" class="form-control" id="name3" name="family_name3">
                        </div>
                        <div class="col-md-3 mb-3">
                            <input type="text" class="form-control" id="phone3" name="family_phone3">
                        </div>
                        <div class="col-md-3 mb-3">
                            <input type="text" class="form-control" id="age3" name="family_age3">
                        </div>
                        <div class="col-md-3 mb-3">
                            <input type="date" class="form-control" id="dob3" name="family_dob3">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <input type="text" class="form-control" id="name4" name="family_name4">
                        </div>
                        <div class="col-md-3 mb-3">
                            <input type="text" class="form-control" id="phone4" name="family_phone4">
                        </div>
                        <div class="col-md-3 mb-3">
                            <input type="text" class="form-control" id="age4" name="family_age4">
                        </div>
                        <div class="col-md-3 mb-3">
                            <input type="date" class="form-control" id="dob4" name="family_dob4">
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header">Professional Details</div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Main Occupation:</label>
                            <select class="form-control" id="mainOccupation" name="main_occupation" required>
                                <option value="">Select</option>
                                <option value="Farmer">Farmer</option>
                                <option value="Business">Business</option>
                                <option value="Employee">Employee</option>
                                <option value="Foreign Employee">Foreign Employee</option>
                                <option value="Others">Others</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Spouse's Occupation:</label>
                            <select class="form-control" id="spouseOccupation" name="spouse_occupation">
                                <option value="">Select</option>
                                <option value="farmer">Farmer</option>
                                <option value="business">Business</option>
                                <option value="employee">Employee</option>
                                <option value="foreignEmployee">Foreign Employee</option>
                                <option value="others">Others</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="mainOccupationDescription" class="form-label">Describe Main Occupation:</label>
                            <textarea class="form-control" id="mainOccupationDescription" name="main_occupation_detail" rows="3"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="spouseOccupationDescription" class="form-label">Describe Spouse's
                                Occupation:</label>
                            <textarea class="form-control" id="spouseOccupationDescription" name="spouse_occupation_detail" rows="3"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header">Other Details</div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Other earning person in family (except self and spouse):</label>
                            <div class="col-md-6 mb-3">
                                <label for="otherEarningName" class="form-label">Name:</label>
                                <input type="text" class="form-control" id="otherEarningName" name="other_earning_person_name">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="otherEarningRelation" class="form-label">Relation:</label>
                                <input type="text" class="form-control" id="otherEarningRelation" name="other_earning_relation">
                            </div>
                            <div class="mb-3">
                                <label for="otherEarningOccupationDetails" class="form-label">Occupation
                                    details:</label>
                                <textarea class="form-control" id="otherEarningOccupationDetails" name="other_earning_occupation_details" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">If self or other member of family is in high ranking post in
                                politics, administration or organization:</label>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="high_ranking_post" id="highRankingPostYes" value="yes">
                                <label class="form-check-label" for="highRankingPostYes">Yes</label>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="high_ranking_post" id="highRankingPostNo" value="no" checked>
                                <label class="form-check-label" for="highRankingPostNo">No</label>
                            </div>
                            <div class="">
                                <div class="mb-3">
                                    <label for="highRankingName" class="form-label">Name:</label>
                                    <input type="text" class="form-control" id="highRankingName" name="high_ranking_name">
                                </div>
                                <div class="mb-3">
                                    <label for="highRankingRelation" class="form-label">Relation:</label>
                                    <input type="text" class="form-control" id="highRankingRelation" name="high_ranking_relation">
                                </div>
                                <div>
                                    <label for="highRankingPostName" class="form-label">Post:</label>
                                    <input type="text" class="form-control" id="highRankingPostName" name="high_ranking_post_name">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <h2 class="mt-4">Income Source Details</h2>
            <div class="form-group">
                <label for="annualIncome">Annual Income Source of Family</label>
                <select class="form-control" id="annualIncome" name="annual_income" required>
                    <option disabled="" selected="">Select Income Range</option>
                    <option value="below 4 lakhs">4 Lakhs Below</option>
                    <option value="4-10 lakhs">4-10 Lakhs</option>
                    <option value="10-20 lakhs">10-20 Lakhs</option>
                    <option value="20-50 lakhs">20-50 Lakhs</option>
                    <option value="above 50 lakhs">50 Lakhs Above</option>
                </select>
            </div>

            <p class="mt-3">If the annual Income of family is more than 4 lakhs, the latest Fiscal Year income and it's
                source should be included</p>

            <div class="row mt-3">
                <div class="col-4">
                    <label>Farmer</label>
                    <input type="text" class="form-control" id="farmerIncome" name="farmer_income">
                </div>
                <div class="col-4">
                    <label>Business</label>
                    <input type="text" class="form-control" id="business_income" name="business_income">
                </div>
                <div class="col-4">
                    <label>Domestic Employee</label>
                    <input type="text" class="form-control" id="domestic_employee_income" name="domestic_employee_income">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-4">
                    <label>Foreign Employee</label>
                    <input type="text" class="form-control" id="foreignEmployeeIncome" name="foreign_employee_income">
                </div>
                <div class="col-4">
                    <label>Other</label>
                    <input type="text" class="form-control" id="otherIncome" name="other_income">
                </div>
                <div class="col-4">
                    <label>Total</label>
                    <input type="text" class="form-control" id="totalIncome" readonly name="total_income">
                </div>
            </div>

            <h2 class="mt-4">Financial Transaction Details</h2>
            <div class="row mt-3">
                <div class="col-4">
                    <label>Share</label>
                    <input type="text" class="form-control" id="share_amount" name="share_amount">
                </div>
                <div class="col-4">
                    <label>Saving</label>
                    <input type="text" class="form-control" id="saving_amount" name="saving_amount">
                </div>
                <div class="col-4">
                    <label>Other</label>
                    <input type="text" class="form-control" id="other_financial_amount" name="other_financial_amount">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-4">
                    <label>Yearly Transaction Times</label>
                    <input type="text" class="form-control" id="yearly_transaction_times" name="yearly_transaction_times">
                </div>
                <div class="col-4">
                    <label>Estimated Annual Deposit Amount</label>
                    <input type="text" class="form-control" id="estimatedDepositAmount" name="estimated_deposit_amount">
                </div>
                <div class="col-4">
                    <label>Estimated Loan Transaction</label>
                    <input type="text" class="form-control" id="estimatedLoanAmount" name="estimated_loan_amount">
                </div>
            </div>

            <div class="form-group form-check mt-4">
            </div>
            <h2 class="mt-4">Business Detail</h2>
            <div class="form-group">
                <label for="firmName">Name of Firm/Company</label>
                <input type="text" name="firm_name" class="form-control" id="firmName" placeholder="Enter Firm/Company Name">
            </div>
            <div class="form-group">
                <label>Firm/Company Address</label>
            </div>
            <div class="row mt-3">
                <div class="col-4">
                    <label>State</label>
                    <input type="text" name="business_state" class="form-control" id="businessState">
                </div>
                <div class="col-4">
                    <label>District</label>
                    <input type="text" name="business_district" class="form-control" id="businessDistrict">
                </div>
                <div class="col-4">
                    <label>Rural Mcp/Municipality</label>
                    <input type="text" name="business_municipality" class="form-control" id="businessMunicipality">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-4">
                    <label>Ward No</label>
                    <input type="text" class="form-control" id="businessWard" name="business_ward">
                </div>
                <div class="col-4">
                    <label>Village/Tole</label>
                    <input type="text" class="form-control" id="businessVillage" name="business_village">
                </div>
                <div class="col-4">
                    <label>House No</label>
                    <input type="text" class="form-control" id="businessHouseNo" name="business_house_no">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-4">
                    <label>Contact Person</label>
                    <input type="text" class="form-control" id="businessContactPerson" name="business_contact_person">
                </div>
                <div class="col-4">
                    <label>Contact Email</label>
                    <input type="email" class="form-control" id="businessContactEmail" name="business_contact_email">
                </div>
            </div>

            <h2 class="mt-4">Cooperative Membership Details</h2>
            <div class="form-group">
                <label for="membershipObjectives">Objectives of getting Membership:</label>
                <input type="text" class="form-control" id="membershipObjectives" placeholder="Enter your objectives" name="membership_objectives">
            </div>
            <div class="form-group">
                <label>Membership in other Cooperatives:</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="other_membership" id="membershipYes" value="yes">
                    <label class="form-check-label" for="membershipYes">Yes</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="other_membership" id="membershipNo" value="no" checked>
                    <label class="form-check-label" for="membershipNo">No</label>
                </div>
            </div>
            <div class="mt-3">
                <label>If yes, give details:</label>
                <div class="row">
                    <div class="col-6">
                        <label>Name</label>
                        <input type="text" class="form-control" id="otherMembershipName1" name="other_membership_name1" placeholder="Name 1">
                    </div>
                    <div class="col-6">
                        <label>Membership</label>
                        <input type="text" class="form-control" id="otherMembershipDetails1" name="other_membership_number1" placeholder="Membership 1">
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-6">
                        <input type="text" class="form-control" id="otherMembershipName2" name="other_membership_name2" placeholder="Name 2">
                    </div>
                    <div class="col-6">
                        <input type="text" class="form-control" id="otherMembershipDetails2" name="other_membership_number2" placeholder="Membership 2">
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-6">
                        <input type="text" class="form-control" id="otherMembershipName3" name="other_membership_name3" placeholder="Name 3">
                    </div>
                    <div class="col-6">
                        <input type="text" class="form-control" id="otherMembershipDetails3" name="other_membership_number3" placeholder="Membership 3">
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <div class="form-group">
                    <label>If other family member have got the membership of the other cooperatives:</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="family_other_membership" id="membershipYes" value="yes">
                        <label class="form-check-label" for="membershipYes">Yes</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="family_other_membership" id="membershipNo" value="no" checked>
                        <label class="form-check-label" for="membershipNo">No</label>
                    </div>
                </div>
                <label>If yes, give details:</label>
                <div class="row">
                    <div class="col-3">
                        <label>Name</label>
                        <input type="text" class="form-control" placeholder="Name 1" name="membership_family_name1">
                    </div>
                    <div class="col-3">
                        <label>Relation</label>
                        <input type="text" class="form-control" placeholder="Relation 1" name="membership_family_relation1">
                    </div>
                    <div class="col-3">
                        <label>Cooperative Name & address</label>
                        <input type="text" class="form-control" placeholder="Cooperative Name 1" name="membership_family_cooperative1">
                    </div>
                    <div class="col-3">
                        <label>Membership No</label>
                        <input type="text" class="form-control" placeholder="Membership No 1" name="membership_family_membership_number1">
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-3">
                        <input type="text" class="form-control" placeholder="Name 2" name="membership_family_name2">
                    </div>
                    <div class="col-3">
                        <input type="text" class="form-control" placeholder="Relation 2" name="membership_family_relation2">
                    </div>
                    <div class="col-3">
                        <input type="text" class="form-control" placeholder="Cooperative Name 2" name="membership_family_cooperative2">
                    </div>
                    <div class="col-3">
                        <input type="text" class="form-control" placeholder="Membership No 2" name="membership_family_membership_number2">
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-3">
                        <input type="text" class="form-control" placeholder="Name 3" name="membership_family_name3">
                    </div>
                    <div class="col-3">
                        <input type="text" class="form-control" placeholder="Relation 3" name="membership_family_relation3">
                    </div>
                    <div class="col-3">
                        <input type="text" class="form-control" placeholder="Cooperative Name 3" name="membership_family_cooperative3">
                    </div>
                    <div class="col-3">
                        <input type="text" class="form-control" placeholder="Membership No 3" name="membership_family_membership_number3">
                    </div>
                </div>
            </div>
            <br>
            <br>
            <div class="form-group">
                <label for="input1">If you have got the membership of more than one cooperative , give reason</label>
                <input type="text" class="form-control" id="input1" name="multiple_membership_reason">
            </div>
            <div class="form-group">
                <label for="input2">If other family member have got the membership of more than one coopertive, give
                    reason</label>
                <input type="text" class="form-control" id="input2" name="family_multiple_membership_reason">
            </div>
            <div class="form-group">
                <label>
                    Whether other member of your family got membership in this cooperative or not:</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="family_has_membership" id="acceptanceYes" value="yes">
                    <label class="form-check-label" for="acceptanceYes">Yes</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="family_has_membership" id="acceptanceNo" value="no" checked>
                    <label class="form-check-label" for="acceptanceNo">No</label>
                </div>
            </div>

            <label>If Yes, Give Details</label>

            <div class="row mt-3">
                <div class="col-6">
                    <label>Name Surname</label>
                    <input type="text" class="form-control" name="member_family_name1">
                </div>
                <div class="col-6">
                    <label>Membership No</label>
                    <input type="text" class="form-control" name="member_family_membership_number1">
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-6">
                    <input type="text" class="form-control" name="member_family_name2">
                </div>
                <div class="col-6">
                    <input type="text" class="form-control" name="member_family_membership_number2">
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-6">
                    <input type="text" class="form-control" name="member_family_name3">
                </div>
                <div class="col-6">
                    <input type="text" class="form-control" name="member_family_membership_number3">
                </div>
            </div>
            <br>

            <h2 class="mt-4">Nominee</h2>

            <p class="mt-4">I <input type="text" name="member_name"> maintaining Membership No : <input type="text" name="membership_number">
                at
                EKTA Multipurpose Co-Operative Ltd., hereby given details of the nominee to receive any sum of amount which
                may
                be due to me from EKTA Multipurpose Co-Operative Ltd. in the event of my death.</p>

            <div class="row mt-3">
                <div class="col-4">
                    <label>Mr./Mrs./Miss</label>
                    <input type="text" class="form-control" placeholder="Nominee Name" name="nominee_name" required>
                </div>
                <div class="col-4">
                    <label>Relation</label>
                    <input type="text" class="form-control" name="nominee_relation" required>
                </div>
                <div class="col-4">
                    <label>Permanent Address</label>
                    <input type="text" class="form-control" name="nominee_permanent_address" required>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-4">
                    <label>Contact Address</label>
                    <input type="text" class="form-control" name="nominee_contact_address">
                </div>
                <div class="col-4">
                    <label>Tel./Mobile No</label>
                    <input type="text" class="form-control" name="nominee_phone">
                </div>
                <div class="col-4">
                    <label>Email</label>
                    <input type="text" class="form-control" name="nominee_email">
                </div>
            </div>

            <p>If the above mention information change due to any reason, I will inform within 35 days of such changes.
                All
                the above mention informtion is coreect and true, if false I am ready to face the legal actions.</p>

            <h2 class="mt-4">File Upload</h2>
            <div class="row mt-3">
                <div class="col-4">
                    <label>Passport Size Photo</label>
                    <input type="file" class="form-control-file" accept="image/*" name="photo" required>
                </div>
                <div class="col-4">
                    <label>Citizenship Card</label>
                    <input type="file" class="form-control-file" accept="image/*" name="citizenship" required>
                </div>
                <div class="col-4">
                    <label>Signature</label>
                    <input type="file" class="form-control-file" accept="image/*" name="signature" required>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-4">
                    <label>Thumb Print</label>
                    <input type="file" class="form-control-file" accept="image/*" name="thumb_print">
                </div>
                <div class="col-4">
                    <label>Nominee Passport Size Photo</label>
                    <input type="file" class="form-control-file" accept="image/*" name="nominee_photo">
                </div>
            </div>
            <button type="submit" class="submit-btn">Send</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Calculate total income
        function calculateTotal() {
            const farmer = parseFloat(document.getElementById('farmerIncome').value) || 0;
            const business = parseFloat(document.getElementById('business_income').value) || 0;
            const domestic = parseFloat(document.getElementById('domestic_employee_income').value) || 0;
            const foreign = parseFloat(document.getElementById('foreignEmployeeIncome').value) || 0;
            const other = parseFloat(document.getElementById('otherIncome').value) || 0;

            const total = farmer + business + domestic + foreign + other;
            document.getElementById('totalIncome').value = total;
        }

        // Add event listeners to income fields
        document.getElementById('farmerIncome').addEventListener('input', calculateTotal);
        document.getElementById('business_income').addEventListener('input', calculateTotal);
        document.getElementById('domestic_employee_income').addEventListener('input', calculateTotal);
        document.getElementById('foreignEmployeeIncome').addEventListener('input', calculateTotal);
        document.getElementById('otherIncome').addEventListener('input', calculateTotal);
    </script>
</body>
</html>