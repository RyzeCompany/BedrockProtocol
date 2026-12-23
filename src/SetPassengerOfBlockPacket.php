<?php
declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol;

use Ramsey\Uuid\UuidInterface;
use pocketmine\network\mcpe\protocol\types\PassengerOfBlockArguments;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use pocketmine\network\mcpe\protocol\types\BlockPosition;

/** Passenger begins/stops riding a block; introduced in 2225 (ID 357). */
class SetPassengerOfBlockPacket extends DataPacket implements ClientboundPacket{
	public const NETWORK_ID = ProtocolInfo::SET_PASSENGER_OF_BLOCK_PACKET;

	private int $passenger;
	private ?BlockPosition $position;
	private ?Vector3 $offset;
	private float $rotation;
	private float $rotationLimit;
	private int $emoteType;
	public int $blockType = 0;
	public ?UuidInterface $packId = null;

	public static function create(int $passenger, ?BlockPosition $position = null, ?Vector3 $offset = null, float $rotation = 0.0, float $rotationLimit = 0.0, int $emoteType = 0) : self{
		if(($position === null) !== ($offset === null)){
			throw new \InvalidArgumentException("Position and offset must either both exist or both be absent");
		}
		if($emoteType < 0 || $emoteType > 2){
			throw new \InvalidArgumentException("Invalid passenger emote type $emoteType");
		}
		$result = new self;
		$result->passenger = $passenger;
		$result->position = $position;
		$result->offset = $offset;
		$result->rotation = $rotation;
		$result->rotationLimit = $rotationLimit;
		$result->emoteType = $emoteType;
		return $result;
	}

	public function getPassenger() : int{ return $this->passenger; }
	public function getPosition() : ?BlockPosition{ return $this->position; }
	public function getOffset() : ?Vector3{ return $this->offset; }
	public function getRotation() : float{ return $this->rotation; }
	public function getRotationLimit() : float{ return $this->rotationLimit; }
	public function getEmoteType() : int{ return $this->emoteType; }

	protected function decodePayload(ByteBufferReader $in, int $protocolId) : void{
		$this->passenger = CommonTypes::getActorUniqueId($in);
		$data = CommonTypes::readOptional($in, static fn(ByteBufferReader $in) => PassengerOfBlockArguments::read($in, $protocolId));
		$this->position = $data?->position;
		$this->offset = $data?->offset;
		$this->rotation = $data?->rotation ?? 0.0;
		$this->rotationLimit = $data?->rotationLimit ?? 0.0;
		$this->emoteType = $data?->emoteType ?? 0;
		$this->blockType = $data?->blockType ?? 0;
		$this->packId = $data?->packId;
	}

	protected function encodePayload(ByteBufferWriter $out, int $protocolId) : void{
		CommonTypes::putActorUniqueId($out, $this->passenger);
		$data = $this->position === null ? null : new PassengerOfBlockArguments(
			$this->position, $this->offset ?? throw new \LogicException("Passenger offset required"),
			$this->rotation, $this->rotationLimit, $this->emoteType, $this->blockType, $this->packId
		);
		CommonTypes::writeOptional($out, $data, static fn(ByteBufferWriter $out, PassengerOfBlockArguments $value) => $value->write($out, $protocolId));
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleSetPassengerOfBlock($this);
	}
}
