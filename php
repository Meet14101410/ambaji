<?php

class AmbajiInfoSystem {
    private $city_facts;
    private $points_of_interest;

    public function __construct() {
        $this->city_facts = [
            "Location" => "Gujarat, India (close to Rajasthan border)",
            "Population" => "Approx. 20,000 (town area)",
            "Known For" => "Ambaji Temple, one of the 51 Shakti Peeths, and tribal culture"
        ];
        
        $this->points_of_interest = [
            [
                "name" => "Ambaji Temple",
                "type" => "Religious Site",
                "description" => "A major Shakti Peeth dedicated to Goddess Amba, revered by millions."
            ],
            [
                "name" => "Gabbar Hill",
                "type" => "Pilgrimage Site",
                "description" => "A hill near the temple, believed to be the original seat of the Goddess. Accessible by ropeway."
            ],
            [
                "name" => "Kamakshi Mandir",
                "type" => "Temple Complex",
                "description" => "A temple dedicated to Goddess Kamakshi, featuring various regional temple styles."
            ]
        ];
    }

    public function getCityFact($fact_name) {
        if (isset($this->city_facts[$fact_name])) {
            return "<strong>" . htmlspecialchars($fact_name) . "</strong>: " . htmlspecialchars($this->city_facts[$fact_name]);
        } else {
            return "Fact not found: " . htmlspecialchars($fact_name);
        }
    }

    public function searchPointsOfInterest($search_term) {
        $found_pois = [];
        $lower_search_term = strtolower($search_term);

        foreach ($this->points_of_interest as $poi) {
            // Search by name or type
            if (strpos(strtolower($poi["name"]), $lower_search_term) !== false || strpos(strtolower($poi["type"]), $lower_search_term) !== false) {
                $found_pois[] = $poi;
            }
        }
        return $found_pois;
    }
}

$info_system = new AmbajiInfoSystem();

echo "<h2>Ambaji City Facts</h2>";
echo "<p>" . $info_system->getCityFact("Location") . "</p>";
echo "<p>" . $info_system->getCityFact("Known For") . "</p>";

echo "<h2>Searching for 'Temple'</h2>";
$temple_results = $info_system->searchPointsOfInterest("Temple");
if (!empty($temple_results)) {
    foreach ($temple_results as $result) {
        echo "<p><strong>Name</strong>: " . htmlspecialchars($result["name"]) . "</p>";
        echo "<p><strong>Type</strong>: " . htmlspecialchars($result["type"]) . "</p>";
        echo "<p><strong>Description</strong>: " . htmlspecialchars($result["description"]) . "</p>";
        echo "<hr>";
    }
} else {
    echo "<p>No matching points of interest found.</p>";
}

?>
