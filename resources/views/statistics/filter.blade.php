public function filter(Request $request)
    {
        $statType = $request->input('stat_type');
        $sectorType = $request->input('sector_type');
        $subcategory = $request->input('subcategory');
        $extraSubcategory = $request->input('extra_subcategory');
        $statMode = $request->input('stat_mode');

        $data = $this->getStatsData($statType, $sectorType, $subcategory, $extraSubcategory, $statMode);

        return response()->json([
            'labels' => array_column($data, 'label'),
            'data' => array_column($data, 'total')
        ]);
    }
