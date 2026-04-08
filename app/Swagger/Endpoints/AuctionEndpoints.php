<?php

namespace App\Swagger\Endpoints;
/**
 * @OA\Tag(
 *     name="Auctions",
 *     description="Auction APIs"
 * )
 */
class AuctionEndpoints
{

   // search auctions
    /**
     * @OA\Get(
     *     path="/api/auctions/search",
     *     summary="Search auctions",
     *     tags={"Auctions"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(
     *         name="query",
     *         in="query",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
        *         response=200,
        *         description="Success",
        *         @OA\JsonContent(
        *             type="array",
        *             @OA\Items(ref="#/components/schemas/Auction")
        *         )
        *     )
     * )
     */
    public function search(){}

    
    // filter auctions
    /**
     * @OA\Get(
     *     path="/api/auctions/filter",
     *     summary="Filter auctions",
     *     tags={"Auctions"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(
     *         name="status",
     *         in="query",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="start_time",
     *         in="query",
     *         required=false,
     *         @OA\Schema(type="string", format="date-time")
     *     ),
     *     @OA\Parameter(
     *         name="end_time",
     *         in="query",
     *         required=false,
     *         @OA\Schema(type="string", format="date-time")
     *     ),
     *     @OA\Parameter(
     *         name="min_price",
     *         in="query",
     *         required=false,
     *         @OA\Schema(type="number")
     *     ),
     *     @OA\Parameter(
     *         name="max_price",
     *         in="query",
     *         required=false,
     *         @OA\Schema(type="number")
     *     ),
     *     @OA\Parameter(
     *         name="sort_by",
     *         in="query",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="sort_direction",
     *         in="query",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(ref="#/components/schemas/Auction")
     *         )
     *     )
     * )
     */
    public function filter(){}

     // active auctions
    /**
     * @OA\Get(
     *     path="/api/auctions/active",
     *     summary="List active auctions",
     *     tags={"Auctions"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(ref="#/components/schemas/Auction")
     *         )
     *     )
     * )
     */
    public function active(){}

    
    // upcoming auctions
    /**
     * @OA\Get(
     *     path="/api/auctions/upcoming",
     *     summary="List upcoming auctions",
     *     tags={"Auctions"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(ref="#/components/schemas/Auction")
     *         )
     *     )
     * )
     */
    public function upcoming(){}


    /**
     * @OA\Get(
     *     path="/api/auctions/closed",
     *     summary="List closed auctions",
     *     tags={"Auctions"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(ref="#/components/schemas/Auction")
     *         )
     *     )
     * )
     */
    public function closed(){}


     // reposted auctions
    /**
     * @OA\Get(
     *     path="/api/auctions/reposted",
     *     summary="List reposted auctions",
     *     tags={"Auctions"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(ref="#/components/schemas/Auction")
     *         )
     *     )
     * )
     */
    public function reposted(){}

    // paid auctions
    /**
     * @OA\Get(
     *     path="/api/auctions/paid",
     *     summary="List paid auctions",
     *     tags={"Auctions"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(ref="#/components/schemas/Auction")
     *         )
     *     )
     * )
     */
    public function paid(){}

    

    /**
     * @OA\Post(
     *     path="/api/auctions/join/{id}",
     *     summary="Join auction",
     *     tags={"Auctions"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(ref="#/components/schemas/Auction")
     *     )
     * )
     */

    public function join(){}


      /**
     * @OA\Get(
     *     path="/api/auctions",
     *     summary="List auctions",
     *     tags={"Auctions"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(ref="#/components/schemas/Auction")
     *         )
     *     )
     * )
     */
    public function index(){}

   /**
 * @OA\Post(
 *     path="/api/auctions",
 *     summary="Create auction",
 *     tags={"Auctions"},
 *     security={{"sanctumAuth":{}}},
 *
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\MediaType(
 *             mediaType="multipart/form-data",
 *             @OA\Schema(ref="#/components/schemas/Auction")
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=201,
 *         description="Success",
 *         @OA\JsonContent(ref="#/components/schemas/Auction")
 *     )
 * )
 */
public function store() {}


  

    /**
     * @OA\Get(
     *     path="/api/auctions/{id}",
     *     summary="Show auction",
     *     tags={"Auctions"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(ref="#/components/schemas/Auction")
     *     )
     * )
     */
    public function show(){}




    /**
     * @OA\Delete(
     *     path="/api/auctions/{id}",
     *     summary="Delete auction",
     *     tags={"Auctions"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Response(
     *         response=204,
     *         description="Success"
     *     )
     * )
     */
    public function destroy(){}

   

   

    

}
