<?php

namespace Kinintel\Services\Hook\Hook\BigQueryTransformer;

class FeedbackIntelligenceBigQueryTransformer implements BigQueryDataTransformer {

    /**
     * Function to transform feedback intelligence data into the format required by Google BigQuery
     *
     * @param array $data
     *
     * @return array
     */
    public function transform(array $data): array {

        // Do nothing with empty data
        if (empty($data)) {
            return [];
        }

        $transformedData = [];
        $globalFeedbackDate = date("Y-m-d H:i:s");

        foreach ($data as $dataItem) {

            // Ignore non-array data
            if (!is_array($dataItem)) {
                continue;
            }

            $feedbackType = $dataItem["type"] ?? null;

            // We only care about feedback intelligence data
            if ($feedbackType !== "feedback_intelligence") {
                continue;
            }

            $signal = $dataItem["signal"] ?? null;
            $feedbackDate = $dataItem["feedback_date"] ?? $globalFeedbackDate;
            $extraData = $dataItem["extra_data"] ?? null;

            // Ignore rows with bad signal data
            if (!is_string($signal) || trim($signal) === "" || !is_array($extraData) || empty($extraData)) {
                continue;
            }

            $intelligenceKey = $extraData["intelligence_source_key"] ?? null;

            // Ignore rows with no intelligence key
            if (!is_string($intelligenceKey) || trim($intelligenceKey) === "") {
                continue;
            }

            // Avoid duplicating intelligence key in transformed data
            unset($extraData["intelligence_source_key"]);

            foreach ($extraData as $key => $value) {

                $transformedData[] = [
                    "signal" => $signal,
                    "feedback_date" => $feedbackDate,
                    "intelligence_key" => $intelligenceKey,
                    "key" => $key,
                    "value" => $value
                ];
            }
        }

        return $transformedData;
    }

}