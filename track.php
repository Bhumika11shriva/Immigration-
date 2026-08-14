<?php

session_start();

$application = $_SESSION["application"] ?? null;
unset($_SESSION["application"]);

$status = $_GET["status"] ?? "";

require_once "includes/header.php";

?>

    <style>

        .track-page {
            min-height: 75vh;
            padding: 80px 20px;
            background: #f5f5f5;
        }

        .track-container {
            max-width: 850px;
            margin: auto;
        }

        .track-heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .track-heading span {
            color: #e50914;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 3px;
        }

        .track-heading h1 {
            font-size: 42px;
            margin: 10px 0;
        }

        .track-heading p {
            color: #666;
        }

        .track-form {
            background: #080808;
            padding: 35px;
            border-radius: 8px;
            display: flex;
            gap: 15px;
        }

        .track-form input {
            flex: 1;
            padding: 15px;
            border: none;
            border-radius: 5px;
            font-size: 15px;
            outline: none;
        }

        .track-form button {
            background: #e50914;
            color: white;
            border: none;
            padding: 15px 25px;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        .track-form button:hover {
            background: #b20710;
        }

        .application-result {
            margin-top: 30px;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .application-result h2 {
            margin-bottom: 20px;
        }

        .application-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .application-item {
            padding: 15px;
            background: #f5f5f5;
            border-left: 3px solid #e50914;
        }

        .application-item strong {
            display: block;
            margin-bottom: 5px;
        }

        .application-item span {
            color: #555;
        }

        .status {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 20px;
            background: #e50914;
            color: white !important;
            font-weight: bold;
        }

        .not-found {
            margin-top: 25px;
            background: #fff;
            border-left: 4px solid #e50914;
            padding: 18px;
            color: #555;
        }

        @media(max-width: 600px) {

            .track-heading h1 {
                font-size: 32px;
            }

            .track-form {
                flex-direction: column;
            }

            .application-grid {
                grid-template-columns: 1fr;
            }

        }

    </style>

<section class="track-page">

    <div class="track-container">


        <div class="track-heading">

            <span>
                APPLICATION TRACKING
            </span>

            <h1>
                Track Your Application
            </h1>

            <p>
                Enter your application number to check
                your latest immigration application status.
            </p>

        </div>


        <!-- TRACK FORM -->

        <form
            class="track-form"
            action="actions/track_application.php"
            method="POST"
        >

            <input
                type="text"
                name="application_no"
                placeholder="Enter Application Number"
                required
            >

            <button type="submit">
                Track Application
            </button>

        </form>


        <!-- APPLICATION FOUND -->

        <?php if ($status === "found" && $application): ?>

            <div class="application-result">

                <h2>
                    Application Details
                </h2>

                <div class="application-grid">


                    <div class="application-item">

                        <strong>
                            Application Number
                        </strong>

                        <span>
                            <?php
                            echo htmlspecialchars(
                                $application["application_no"]
                            );
                            ?>
                        </span>

                    </div>


                    <div class="application-item">

                        <strong>
                            Applicant Name
                        </strong>

                        <span>
                            <?php
                            echo htmlspecialchars(
                                $application["name"]
                            );
                            ?>
                        </span>

                    </div>


                    <div class="application-item">

                        <strong>
                            Country
                        </strong>

                        <span>
                            <?php
                            echo htmlspecialchars(
                                $application["country"]
                            );
                            ?>
                        </span>

                    </div>


                    <div class="application-item">

                        <strong>
                            Visa Type
                        </strong>

                        <span>
                            <?php
                            echo htmlspecialchars(
                                $application["visa_type"]
                            );
                            ?>
                        </span>

                    </div>


                    <div class="application-item">

                        <strong>
                            Application Status
                        </strong>

                        <span class="status">
                            <?php
                            echo htmlspecialchars(
                                $application["status"]
                            );
                            ?>
                        </span>

                    </div>


                    <div class="application-item">

                        <strong>
                            Last Updated
                        </strong>

                        <span>
                            <?php
                            echo htmlspecialchars(
                                $application["updated_at"]
                            );
                            ?>
                        </span>

                    </div>


                </div>


                <?php if (!empty($application["remarks"])): ?>

                    <div style="margin-top:20px;">

                        <strong>
                            Remarks
                        </strong>

                        <p style="margin-top:8px;color:#666;">
                            <?php
                            echo nl2br(
                                htmlspecialchars(
                                    $application["remarks"]
                                )
                            );
                            ?>
                        </p>

                    </div>

                <?php endif; ?>


            </div>

        <?php endif; ?>


        <!-- NOT FOUND -->

        <?php if ($status === "not_found"): ?>

            <div class="not-found">

                ❌
                No application found with this
                application number.

                Please check the number and try again.

            </div>

        <?php endif; ?>


        <?php if ($status === "empty"): ?>

            <div class="not-found">

                Please enter your application number.

            </div>

        <?php endif; ?>


    </div>

</section>


<?php include "includes/footer.php"; ?>