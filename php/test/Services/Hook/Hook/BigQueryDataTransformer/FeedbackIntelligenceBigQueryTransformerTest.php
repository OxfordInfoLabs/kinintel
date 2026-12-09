<?php

namespace Kinintel\Test\Services\Hook\Hook\BigQueryDataTransformer;

use Kinintel\Services\Hook\Hook\BigQueryTransformer\FeedbackIntelligenceBigQueryTransformer;
use PHPUnit\Framework\TestCase;

class FeedbackIntelligenceBigQueryTransformerTest extends TestCase {

    public function testExpectedFeedbackIntelligenceDataIsCorrectlyTransformed() {

        $originalData = [
            [
                "signal" => "testSignal1",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "type" => "feedback_intelligence",
                "extra_data" => [
                    "intelligence_source_key" => "testIntelligenceValue",
                    "testKey1" => "testValue1",
                    "testKey2" => "testValue2"
                ]
            ],
            [
                "signal" => "testSignal2",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "type" => "feedback_intelligence",
                "extra_data" => [
                    "intelligence_source_key" => "testIntelligenceValue",
                    "testKey3" => "testValue3",
                    "testKey4" => "testValue4"
                ]
            ]
        ];

        $transformedData = [
            [
                "signal" => "testSignal1",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "intelligence_key" => "testIntelligenceValue",
                "key" => "testKey1",
                "value" => "testValue1"
            ],
            [
                "signal" => "testSignal1",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "intelligence_key" => "testIntelligenceValue",
                "key" => "testKey2",
                "value" => "testValue2"
            ],
            [
                "signal" => "testSignal2",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "intelligence_key" => "testIntelligenceValue",
                "key" => "testKey3",
                "value" => "testValue3"
            ],
            [
                "signal" => "testSignal2",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "intelligence_key" => "testIntelligenceValue",
                "key" => "testKey4",
                "value" => "testValue4"
            ],
        ];

        $transformer = new FeedbackIntelligenceBigQueryTransformer();

        $this->assertSame($transformedData, $transformer->transform($originalData));
    }

    public function testOnlyIntelligenceSourceKeyProducesNoRows() {

        $transformer = new FeedbackIntelligenceBigQueryTransformer();

        $originalData = [
            [
                "signal" => "testSignal1",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "type" => "feedback_intelligence",
                "extra_data" => [
                    "intelligence_source_key" => "testIntelligenceValue"
                ]
            ]
        ];

        $this->assertSame([], $transformer->transform($originalData));
    }

    public function testEmptyDataReturnsEmptyArray() {

        $originalData = [];

        $transformer = new FeedbackIntelligenceBigQueryTransformer();

        $this->assertSame([], $transformer->transform($originalData));
    }

    public function testEmptyExtraDataIsIgnored() {

        $transformer = new FeedbackIntelligenceBigQueryTransformer();

        $originalData = [
            [
                "signal" => "testSignal1",
                "type" => "feedback_intelligence",
                "extra_data" => []
            ]
        ];

        $this->assertSame([], $transformer->transform($originalData));
    }

    public function testNonArrayFeedbackRowsAreIgnored() {

        $originalData = [
            "hello",
            123,
            null,
            false,
            ["invalid" => "row"]
        ];

        $transformer = new FeedbackIntelligenceBigQueryTransformer();

        $this->assertSame([], $transformer->transform($originalData));
    }

    public function testNonFeedbackIntelligenceDataIsIgnored() {

        $originalData = [
            [
                "signal" => "testSignal1",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "type" => "feedback_enriched",
                "extra_data" => [
                    "intelligence_source_key" => "testIntelligenceValue",
                    "testKey1" => "testValue1",
                    "testKey2" => "testValue2"
                ]
            ],
            [
                "signal" => "testSignal2",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "type" => "feedback_actioned",
                "extra_data" => [
                    "intelligence_source_key" => "testIntelligenceValue",
                    "testKey3" => "testValue3",
                    "testKey4" => "testValue4"
                ]
            ],
            [
                "signal" => "testSignal3",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "type" => "feedback_noaction",
                "extra_data" => [
                    "intelligence_source_key" => "testIntelligenceValue",
                    "testKey5" => "testValue5",
                    "testKey6" => "testValue6"
                ]
            ],
            [
                "signal" => "testSignal4",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "type" => "feedback_intelligence",
                "extra_data" => [
                    "intelligence_source_key" => "testIntelligenceValue",
                    "testKey7" => "testValue7",
                    "testKey8" => "testValue8"
                ]
            ],
        ];

        $transformedData = [
            [
                "signal" => "testSignal4",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "intelligence_key" => "testIntelligenceValue",
                "key" => "testKey7",
                "value" => "testValue7"
            ],
            [
                "signal" => "testSignal4",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "intelligence_key" => "testIntelligenceValue",
                "key" => "testKey8",
                "value" => "testValue8"
            ],
        ];

        $transformer = new FeedbackIntelligenceBigQueryTransformer();

        $this->assertSame($transformedData, $transformer->transform($originalData));
    }

    public function testMalformedFeedbackIntelligenceDataIsIgnored() {

        $originalData = [
            [
                // missing signal
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "type" => "feedback_intelligence",
                "extra_data" => [
                    "intelligence_source_key" => "testIntelligenceValue",
                    "testKey1" => "testValue1",
                    "testKey2" => "testValue2"
                ]
            ],
            [
                "signal" => "testSignal2",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "type" => "feedback_intelligence",
                "extra_data" => "invalid" // invalid extra_data
            ],
            [
                "signal" => "testSignal3",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "type" => "feedback_intelligence",
                // missing extra_data
            ],
            [
                "signal" => "testSignal4",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "type" => "feedback_intelligence",
                "extra_data" => [
                    // missing intelligence_source_key
                    "testKey7" => "testValue7",
                    "testKey8" => "testValue8"
                ]
            ],
            [
                "signal" => "testSignal5",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "type" => "feedback_intelligence",
                "extra_data" => [
                    "intelligence_source_key" => " ", // whitespace intelligence source key
                    "testKey9" => "testValue9",
                    "testKey10" => "testValue10"
                ]
            ],
        ];

        $transformer = new FeedbackIntelligenceBigQueryTransformer();

        $this->assertSame([], $transformer->transform($originalData));
    }

    public function testFeedbackWithEmptySignalIsIgnored() {

        $originalData = [
            [
                "signal" => "",
                "type" => "feedback_intelligence",
                "extra_data" => [
                    "intelligence_source_key" => "testIntelligenceValue",
                    "testKey1" => "testValue1"
                ]
            ],
            [
                "signal" => "   ",
                "type" => "feedback_intelligence",
                "extra_data" => [
                    "intelligence_source_key" => "testIntelligenceValue",
                    "testKey2" => "testValue2"
                ]
            ]
        ];

        $transformer = new FeedbackIntelligenceBigQueryTransformer();

        $this->assertSame([], $transformer->transform($originalData));
    }

    public function testMissingFeedbackDateWillDefaultToNow() {

        $originalData = [
            [
                "signal" => "testSignal1",
                "feedback_date" => null, // feedback date set to null
                "type" => "feedback_intelligence",
                "extra_data" => [
                    "intelligence_source_key" => "testIntelligenceValue",
                    "testKey1" => "testValue1",
                    "testKey2" => "testValue2"
                ]
            ],
            [
                "signal" => "testSignal2",
                // missing feedback_date
                "type" => "feedback_intelligence",
                "extra_data" => [
                    "intelligence_source_key" => "testIntelligenceValue",
                    "testKey3" => "testValue3",
                    "testKey4" => "testValue4"
                ]
            ]
        ];

        $sameDate = date('Y-m-d H:i:s');

        $transformedData = [
            [
                "signal" => "testSignal1",
                "feedback_date" => $sameDate,
                "intelligence_key" => "testIntelligenceValue",
                "key" => "testKey1",
                "value" => "testValue1"
            ],
            [
                "signal" => "testSignal1",
                "feedback_date" => $sameDate,
                "intelligence_key" => "testIntelligenceValue",
                "key" => "testKey2",
                "value" => "testValue2"
            ],
            [
                "signal" => "testSignal2",
                "feedback_date" => $sameDate,
                "intelligence_key" => "testIntelligenceValue",
                "key" => "testKey3",
                "value" => "testValue3"
            ],
            [
                "signal" => "testSignal2",
                "feedback_date" => $sameDate,
                "intelligence_key" => "testIntelligenceValue",
                "key" => "testKey4",
                "value" => "testValue4"
            ],
        ];

        $transformer = new FeedbackIntelligenceBigQueryTransformer();

        $timeBefore = time();

        $result = $transformer->transform($originalData);

        $timeAfter = time();

        for ($i = 0; $i < count($result); $i++) {
            $item = $result[$i];

            $this->assertSame($transformedData[$i]["signal"], $item["signal"]);
            $this->assertSame($transformedData[$i]["intelligence_key"], $item["intelligence_key"]);
            $this->assertSame($transformedData[$i]["key"], $item["key"]);
            $this->assertSame($transformedData[$i]["value"], $item["value"]);

            $this->assertNotFalse(strtotime($item['feedback_date']));

            $this->assertGreaterThanOrEqual(
                $timeBefore,
                strtotime($item['feedback_date'])
            );

            $this->assertLessThanOrEqual(
                $timeAfter,
                strtotime($item['feedback_date'])
            );
        }
    }

    public function testInvalidIntelligenceSourceKeyIsIgnored() {

        $originalData = [
            [
                "signal" => "testSignal1",
                "type" => "feedback_intelligence",
                "extra_data" => [
                    "intelligence_source_key" => ["invalid"],
                    "testKey1" => "testValue1"
                ]
            ],
            [
                "signal" => "testSignal2",
                "type" => "feedback_intelligence",
                "extra_data" => [
                    "intelligence_source_key" => 123,
                    "testKey2" => "testValue2"
                ]
            ]
        ];

        $transformer = new FeedbackIntelligenceBigQueryTransformer();

        $this->assertSame([], $transformer->transform($originalData));
    }

    public function testFalseyFeedbackValuesArePreserved() {

        $originalData = [
            [
                "signal" => "testSignal1",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "type" => "feedback_intelligence",
                "extra_data" => [
                    "intelligence_source_key" => "testIntelligenceValue",
                    "zero" => 0,
                    "false" => false,
                    "emptyString" => ""
                ]
            ]
        ];

        $transformedData = [
            [
                "signal" => "testSignal1",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "intelligence_key" => "testIntelligenceValue",
                "key" => "zero",
                "value" => 0
            ],
            [
                "signal" => "testSignal1",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "intelligence_key" => "testIntelligenceValue",
                "key" => "false",
                "value" => false
            ],
            [
                "signal" => "testSignal1",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "intelligence_key" => "testIntelligenceValue",
                "key" => "emptyString",
                "value" => ""
            ]
        ];

        $transformer = new FeedbackIntelligenceBigQueryTransformer();

        $this->assertSame($transformedData, $transformer->transform($originalData));
    }

    public function testMalformedRecordsDoNotPreventValidRecordsBeingTransformed() {

        $originalData = [
            [
                "signal" => "testSignal1",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "type" => "feedback_intelligence",
                "extra_data" => [
                    "intelligence_source_key" => "testIntelligenceValue",
                    "testKey1" => "testValue1"
                ]
            ],
            [
                "signal" => "testSignal2",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "type" => "feedback_intelligence",
                "extra_data" => "invalid" // invalid extra_data
            ],
            [
                "signal" => "testSignal3",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "type" => "feedback_intelligence",
                "extra_data" => [
                    "intelligence_source_key" => "testIntelligenceValue",
                    "testKey3" => "testValue3"
                ]
            ]
        ];

        $transformedData = [
            [
                "signal" => "testSignal1",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "intelligence_key" => "testIntelligenceValue",
                "key" => "testKey1",
                "value" => "testValue1"
            ],
            [
                "signal" => "testSignal3",
                "feedback_date" => "YYYY-MM-DD HH:ii:ss",
                "intelligence_key" => "testIntelligenceValue",
                "key" => "testKey3",
                "value" => "testValue3"
            ]
        ];

        $transformer = new FeedbackIntelligenceBigQueryTransformer();

        $this->assertSame($transformedData, $transformer->transform($originalData));
    }

}